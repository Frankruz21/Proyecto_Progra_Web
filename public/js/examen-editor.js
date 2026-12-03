function examenEditor() {
    const TIPOS = { opcion_multiple: 'Opción múltiple', completar_espacios: 'Completar espacios' };

    const borrador = () => ({
        tipo: 'opcion_multiple',
        enunciado: '',
        puntaje: 1,
        opciones: [
            { texto: '', es_correcta: true },
            { texto: '', es_correcta: false },
        ],
    });
    const copiar = (o) => JSON.parse(JSON.stringify(o));

    return {
        cfg: {},            // se llena en init() desde los data-* del contenedor
        examenId: null,     // null = examen nuevo; con valor = editando uno ya publicado
        examen: { titulo: '', intentos_max: 1 },
        preguntas: [],      // solo en el navegador hasta Publicar / Guardar cambios
        draft: borrador(),
        editIndex: null,    // null = pregunta nueva
        errores: [],
        enviando: false,
        publicado: false,
        snapshot: '',      

        init() {
            const d = this.$root.dataset;
            this.cfg = {
                leccionId: Number(d.leccionId),
                apiUrl: d.apiUrl,
                volverUrl: d.volverUrl,
                csrf: document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            };

            // Si la lección ya tiene examen, cargarlo
            if (d.examen) {
                try {
                    const ex = JSON.parse(d.examen);
                    this.examenId = ex.id;
                    this.examen = { titulo: ex.titulo, intentos_max: ex.intentos_max };
                    this.preguntas = ex.preguntas;
                } catch (err) {
                    console.error('No se pudo cargar el examen:', err);
                }
            }

            this.snapshot = this.estado();

            window.addEventListener('beforeunload', (e) => {
                if (!this.publicado && this.estado() !== this.snapshot) {
                    e.preventDefault();
                    e.returnValue = '';
                }
            });
        },

        // ---------- Helpers de la vista ----------
        estado() { return JSON.stringify({ examen: this.examen, preguntas: this.preguntas }); },
        etiquetaTipo(t) { return TIPOS[t] ?? t; },
        get numeroActual() { return this.editIndex === null ? this.preguntas.length + 1 : this.editIndex + 1; },
        get totalPuntos() { return this.preguntas.reduce((s, p) => s + Number(p.puntaje), 0); },
        segmentos() { return this.draft.enunciado.split('___'); },
        correctas() { return this.draft.opciones.filter(o => o.es_correcta); },
        numeroCorrecta(i) { return this.draft.opciones.slice(0, i + 1).filter(o => o.es_correcta).length; },
        irArriba() { this.$nextTick(() => this.$refs.scroll.scrollTo({ top: 0, behavior: 'smooth' })); },

        // ---------- Opciones ----------
        cambiarTipo() {
            if (this.draft.tipo === 'opcion_multiple') this.unaSolaCorrecta();
        },
        unaSolaCorrecta() {
            const ops = this.draft.opciones;
            const i = ops.findIndex(o => o.es_correcta);
            ops.forEach((o, k) => { o.es_correcta = k === (i === -1 ? 0 : i); });
        },
        marcarCorrecta(i) {
            this.draft.opciones.forEach((o, k) => { o.es_correcta = k === i; });
        },
        agregarOpcion(correcta = false) {
            this.draft.opciones.push({ texto: '', es_correcta: correcta });
        },
        quitarOpcion(i) {
            this.draft.opciones.splice(i, 1);
            if (this.draft.tipo === 'opcion_multiple') this.unaSolaCorrecta();
        },

        // ---------- Preguntas (solo en memoria) ----------
        nuevaPregunta() {
            this.draft = borrador();
            this.editIndex = null;
            this.errores = [];
        },
        nueva() {
            if (this.editIndex === null && this.draft.enunciado.trim()
                && !confirm('Se descartará la pregunta actual. ¿Continuar?')) return;
            this.nuevaPregunta();
        },
        editar(i) {
            this.draft = copiar(this.preguntas[i]);   // conserva los id de pregunta y opciones
            this.editIndex = i;
            this.errores = [];
        },
        eliminar(i) {
            if (!confirm('¿Quitar esta pregunta del examen?')) return;
            this.preguntas.splice(i, 1);
            if (this.editIndex === i) this.nuevaPregunta();
            else if (this.editIndex !== null && this.editIndex > i) this.editIndex--;
        },

        validarDraft() {
            const d = this.draft;
            const errs = [];
            const ops = d.opciones.filter(o => o.texto.trim() !== '');
            const correctas = ops.filter(o => o.es_correcta).length;

            if (!d.enunciado.trim()) errs.push('Escribe el enunciado de la pregunta.');
            if (ops.length < 2) errs.push('Agrega al menos 2 opciones con texto.');
            if (!correctas) errs.push('Marca al menos una opción correcta (con texto).');

            if (d.tipo === 'completar_espacios') {
                const huecos = (d.enunciado.match(/___/g) || []).length;
                if (!huecos) errs.push('Usa ___ en el enunciado para marcar cada espacio.');
                else if (huecos !== correctas) {
                    errs.push(`El enunciado tiene ${huecos} espacio(s) y ${correctas} respuesta(s) correcta(s).`);
                }
            }

            if (isNaN(Number(d.puntaje)) || Number(d.puntaje) < 0) errs.push('Los puntos deben ser 0 o más.');
            return errs;
        },

        hecho() {
            const errs = this.validarDraft();
            if (errs.length) { this.errores = errs; this.irArriba(); return; }

            const d = copiar(this.draft);
            const pregunta = {
                id: d.id,   // undefined en preguntas nuevas (JSON lo omite)
                tipo: d.tipo,
                enunciado: d.enunciado.trim(),
                puntaje: Number(d.puntaje),
                opciones: d.opciones
                    .filter(o => o.texto.trim() !== '')
                    .map(o => ({ id: o.id, texto: o.texto.trim(), es_correcta: !!o.es_correcta })),
            };

            if (this.editIndex === null) this.preguntas.push(pregunta);
            else this.preguntas.splice(this.editIndex, 1, pregunta);

            this.nuevaPregunta();
        },

        // ---------- Publicar (POST) o Guardar cambios (PUT): una sola petición ----------
        async publicar() {
            this.errores = [];
            const errs = [];
            if (!this.examen.titulo.trim()) errs.push('Escribe el título del examen.');
            const intentos = Number(this.examen.intentos_max);
            if (!Number.isInteger(intentos) || intentos < 1) errs.push('Los intentos deben ser un número entero de 1 o más.');
            if (!this.preguntas.length) errs.push('Agrega al menos una pregunta (botón Hecho).');
            if (errs.length) { this.errores = errs; this.irArriba(); return; }

            if (this.editIndex === null && this.draft.enunciado.trim()
                && !confirm('Tienes una pregunta sin terminar que no se guardará. ¿Continuar?')) return;

            const editando = this.examenId !== null;
            const url = editando ? `${this.cfg.apiUrl}/${this.examenId}` : this.cfg.apiUrl;
            const cuerpo = {
                titulo: this.examen.titulo.trim(),
                intentos_max: intentos,
                preguntas: this.preguntas,
            };
            if (!editando) cuerpo.leccion_id = this.cfg.leccionId;

            this.enviando = true;
            try {
                const res = await fetch(url, {
                    method: editando ? 'PUT' : 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.cfg.csrf,
                    },
                    body: JSON.stringify(cuerpo),
                });

                if (res.status === 422) {
                    const data = await res.json();
                    this.errores = data.errors?.leccion_id
                        ? ['Esta lección ya tiene un examen publicado. Recarga la página para editarlo.']
                        : Object.values(data.errors ?? {}).flat();
                    this.irArriba();
                    return;
                }
                if (!res.ok) throw new Error(`HTTP ${res.status}`);

                this.publicado = true;
                window.location.href = this.cfg.volverUrl;
            } catch (err) {
                console.error('Error guardando examen:', err);
                this.errores = ['No se pudo guardar el examen. Intenta de nuevo.'];
                this.irArriba();
            } finally {
                this.enviando = false;
            }
        },
    };
}