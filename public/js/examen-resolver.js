function examenResolver() {
    return {
        cfg: {},
        abierto: false,
        cargando: false,
        error: '',
        intento: null,      
        examen: null,       
        preguntas: [],
        items: [],           
        resultados: [],      
        progreso: { respondidas: 0, aciertos: 0, total: 0 },
        actual: 0,
        terminado: false,

        init() {
            const d = this.$root.dataset;
            this.cfg = {
                iniciarUrl: d.iniciarUrl,
                responderUrl: d.responderUrl,     
                csrf: document.querySelector('meta[name="csrf-token"]')?.content ?? '',
            };
        },

        async post(url, body = null) {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': this.cfg.csrf,
                },
                body: body ? JSON.stringify(body) : null,
            });

            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                const detalle = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                throw new Error(data.message || detalle || `Error ${res.status}`);
            }
            return data;
        },

        async empezar() {
            if (this.cargando || this.abierto) return;   // ignora el doble clic
            this.abierto = true;
            this.cargando = true;
            this.error = '';
            this.items = [];
            this.terminado = false;

            try {
                const data = await this.post(this.cfg.iniciarUrl);

                this.intento = data.intento;
                this.examen = data.examen;
                this.preguntas = data.preguntas;
                this.progreso = data.progreso;

                // Si se retoma un intento, se salta lo ya respondido
                const hechas = new Set(data.respondidas_ids);
                this.resultados = data.preguntas.map(p => (hechas.has(p.id) ? 'hecha' : null));

                const primera = data.preguntas.findIndex(p => !hechas.has(p.id));
                if (primera === -1) {
                    this.error = 'Este intento no tiene preguntas pendientes.';
                    return;
                }
                this.mostrarPregunta(primera);
            } catch (e) {
                this.error = e.message;
            } finally {
                this.cargando = false;
            }
        },

        mostrarPregunta(idx) {
            if (this.items.some(i => i.tipo === 'pregunta' && i.idx === idx)) return;   // nunca repetir una pregunta
            const q = this.preguntas[idx];
            this.actual = idx + 1;
            this.items.push({
                tipo: 'pregunta',
                idx,
                q,
                bloqueada: false,
                marcas: {},                              
                slots: Array(q.elegir).fill(null),      
                slotMarcas: [],
            });
            this.abajo();
        },

        // Opción múltiple el clic en la opción ya envía la respuesta
        elegir(m, o) {
            this.enviar(m, [o.id]);
        },

        // Completar espacios, cada clic llena el siguiente espacio al llenar el último se evalúa
        elegirHueco(m, o) {
            if (m.bloqueada) return;
            const k = m.slots.indexOf(null);
            if (k === -1) return;

            m.slots[k] = o.id;
            if (!m.slots.includes(null)) this.enviar(m, [...m.slots]);
        },
        quitarSlot(m, k) {
            if (!m.bloqueada) m.slots[k] = null;
        },

        async enviar(m, ids) {
            if (m.bloqueada) return;
            m.bloqueada = true;

            try {
                const url = this.cfg.responderUrl.replace('__ID__', this.intento.id);
                const r = await this.post(url, { pregunta_id: m.q.id, opciones: ids });
                this.aplicarResultado(m, ids, r);
            } catch (e) {
                m.bloqueada = false;    // permite volver a intentar el clic
                this.items.push({ tipo: 'error', texto: e.message });
                this.abajo();
            }
        },

        aplicarResultado(m, ids, r) {
            const texto = (id) => m.q.opciones.find(o => o.id === id)?.texto ?? '';
            const esHuecos = m.q.tipo === 'completar_espacios';

            // Verde la buena rojo la mala
            if (esHuecos) {
                r.detalle.forEach((d, k) => {
                    m.slotMarcas[k] = d.es_correcta ? 'ok' : 'mal';
                    m.marcas[d.opcion_id] = d.es_correcta ? 'ok' : 'mal';
                });
            } else {
                r.correctas_ids.forEach(id => { m.marcas[id] = 'ok'; });
                if (!r.correcta) m.marcas[ids[0]] = 'mal';
            }

            this.items.push({ tipo: 'usuario', texto: ids.map(texto).join(', ') });
            this.items.push({
                tipo: 'feedback',
                ok: r.correcta,
                texto: r.mensaje,
                detalle: (!r.correcta && esHuecos)
                    ? 'Respuesta correcta: ' + r.correctas_ids.map(texto).join(', ')
                    : '',
            });

            this.resultados[m.idx] = r.correcta ? 'ok' : 'mal';
            this.progreso = r.progreso;
            this.abajo();

            // La siguiente pregunta aparece sola 
            setTimeout(() => {
                if (r.resultado) {
                    this.terminado = true;
                    this.items.push({ tipo: 'resultado', r: r.resultado });
                } else {
                    this.mostrarPregunta(m.idx + 1);
                }
                this.abajo();
            }, 900);
        },

        cerrar() {
            if (this.items.length && !this.terminado
                && !confirm('Tu avance queda guardado y podrás continuar este intento después. ¿Salir?')) return;

            this.abierto = false;
            if (this.intento) window.location.reload();    // actualiza el historial de intentos
        },

        abajo() {
            this.$nextTick(() => {
                const c = this.$refs.chat;
                if (c) c.scrollTo({ top: c.scrollHeight, behavior: 'smooth' });
            });
        },

        // Clases según el estado 
        barra(i) {
            return {
                ok: 'bg-green-400',
                mal: 'bg-red-400',
                hecha: 'bg-sky-300',
            }[this.resultados[i]] ?? 'bg-white/25';
        },

        claseOpcion(m, o) {
            const base = 'w-full rounded-xl border px-4 py-3 text-left text-sm transition';
            const marca = m.marcas[o.id];
            if (marca === 'ok') return `${base} border-green-500 bg-green-50 font-medium text-green-700`;
            if (marca === 'mal') return `${base} border-red-400 bg-red-50 font-medium text-red-600`;
            return m.bloqueada
                ? `${base} border-slate-200 bg-slate-50 text-slate-400`
                : `${base} border-slate-200 bg-slate-50 text-slate-700 hover:border-[#0f3a5a] hover:bg-sky-50`;
        },

        claseChip(m, o) {
            const base = 'rounded-lg border px-3 py-1.5 text-sm transition';
            const marca = m.marcas[o.id];
            if (marca === 'ok') return `${base} border-green-500 bg-green-50 text-green-700`;
            if (marca === 'mal') return `${base} border-red-400 bg-red-50 text-red-600`;
            if (m.slots.includes(o.id)) return `${base} border-slate-200 bg-slate-100 text-slate-300`;
            return m.bloqueada
                ? `${base} border-slate-200 bg-slate-50 text-slate-400`
                : `${base} border-slate-200 bg-slate-50 text-slate-700 hover:border-[#0f3a5a] hover:bg-sky-50`;
        },

        claseSlot(m, k) {
            const base = 'mx-1 inline-block min-w-[96px] rounded-lg border px-3 py-1 align-middle text-sm';
            const marca = m.slotMarcas[k];
            if (marca === 'ok') return `${base} border-green-500 bg-green-50 text-green-700`;
            if (marca === 'mal') return `${base} border-red-400 bg-red-50 text-red-600`;
            return m.slots[k]
                ? `${base} border-[#0f3a5a] bg-sky-50 text-[#0a2e4a]`
                : `${base} border-dashed border-slate-300 text-slate-300`;
        },

        textoSlot(m, k) {
            const id = m.slots[k];
            return id ? (m.q.opciones.find(o => o.id === id)?.texto ?? '') : '______';
        },
    };
}
