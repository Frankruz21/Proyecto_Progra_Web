<div class="border border-slate-200 rounded-3xl overflow-hidden bg-white text-[#0f2b3c] shadow-sm my-5">
    {{-- Barra superior --}}
    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-3.5 bg-[#10375c] text-white border-b border-[#0c2946]">
        <div class="flex items-center gap-2.5">
            <span class="inline-flex h-2.5 w-2.5 rounded-full bg-[#a3d977] ring-4 ring-white/15"></span>
            <span class="text-xs font-bold tracking-wide text-white uppercase">
                Laboratorio de práctica
            </span>
        </div>

        <div class="flex items-center gap-2">
            {{-- Selector de lenguaje --}}
            <select id="playground-lang"
                    onchange="cambiarLenguajePlayground()"
                    class="bg-[#0b2742] text-white text-xs font-semibold rounded-full px-3.5 py-1.5 border border-white/20 focus:outline-none focus:border-[#a3d977] cursor-pointer">
                <option value="python" selected>Python </option>
                <option value="sql">SQL / SQLite</option>
                <option value="javascript">JavaScript </option>
            </select>

            {{-- Boton limpiar salida --}}
            <button type="button"
                    onclick="limpiarSalidaPlayground()"
                    class="bg-transparent hover:bg-white/10 text-white text-xs font-semibold px-3.5 py-1.5 rounded-full border border-white/25 transition cursor-pointer">
                Limpiar
            </button>

            {{-- Boton ejecutar --}}
            <button type="button"
                    id="btn-run-playground"
                    onclick="ejecutarCodigoWasm()"
                    class="bg-white hover:bg-slate-100 text-[#10375c] text-xs font-extrabold px-4 py-1.5 rounded-full shadow-2xs transition flex items-center gap-1.5 cursor-pointer">
                <span>▶</span>
                <span>Ejecutar</span>
            </button>
        </div>
    </div>

    {{-- area de codigo --}}
    <div class="relative bg-[#fafbfd]">
        <textarea id="playground-editor"
                  rows="8"
                  spellcheck="false"
                  onkeydown="manejarTabEditor(event)"
                  class="w-full bg-transparent text-[#0f2b3c] font-mono text-sm leading-relaxed p-5 focus:outline-none focus:bg-white transition resize-y"></textarea>
    </div>

    {{-- Consola de salida --}}
    <div class="bg-[#f5f7fb] px-5 py-3.5 border-t border-slate-200">
        <div class="flex items-center justify-between mb-1.5">
            <span class="text-[11px] font-bold uppercase tracking-wider text-[#173e63]">
                Consola de salida
            </span>
        </div>
        <pre id="playground-output" class="text-xs font-mono text-slate-700 bg-white border border-slate-200/80 rounded-2xl p-3.5 whitespace-pre-wrap break-words m-0 min-h-[48px]">Presiona "Ejecutar" para correr el código...</pre>
    </div>
</div>

<script>
(() => {
    const ejemplosPorLenguaje = {
        python: `# Prueba tu código aquí
        def saludar(nombre):
            return f"¡Hola, {nombre}! Bienvenido a UniLearning."

            numeros = [10, 20, 30, 40]
            print(saludar("Estudiante"))
            print("Suma total:", sum(numeros))`,

        sql: `-- Base de datos SQLite temporal en memoria
        CREATE TABLE cursos (id INTEGER PRIMARY KEY, titulo TEXT, precio REAL);
        INSERT INTO cursos (titulo, precio) VALUES ('Python Básico', 0), ('Laravel Avanzado', 850);

        SELECT titulo, precio FROM cursos WHERE precio >= 0;`,

        javascript: `// Prueba tu código JavaScript aquí
        const precios = [250, 500, 1200];
        const total = precios.reduce((acc, p) => acc + p, 0);
        console.log("Total:", total);`

    };

    let pyodideInstance = null;
    let sqlJsModule = null;

    const editorEl = document.getElementById('playground-editor');
    const langEl = document.getElementById('playground-lang');
    const outputEl = document.getElementById('playground-output');
    const statusEl = document.getElementById('wasm-status');
    const runBtn = document.getElementById('btn-run-playground');

    // Carga el ejemplo inicial
    editorEl.value = ejemplosPorLenguaje[langEl.value];

    window.cambiarLenguajePlayground = function () {
        const lang = langEl.value;
        editorEl.value = ejemplosPorLenguaje[lang] || '';
        outputEl.textContent = 'Presiona "Ejecutar" para correr el código...';
    };

    window.limpiarSalidaPlayground = function () {
        outputEl.textContent = '';
    };

    // Permitir indentación con tecla Tab dentro del textarea
    window.manejarTabEditor = function (e) {
        if (e.key === 'Tab') {
            e.preventDefault();
            const start = editorEl.selectionStart;
            const end = editorEl.selectionEnd;
            editorEl.value = editorEl.value.substring(0, start) + '    ' + editorEl.value.substring(end);
            editorEl.selectionStart = editorEl.selectionEnd = start + 4;
        }
    };

    function cargarScript(src) {
        return new Promise((resolve, reject) => {
            if (document.querySelector(`script[src="${src}"]`)) {
                resolve();
                return;
            }
            const s = document.createElement('script');
            s.src = src;
            s.onload = resolve;
            s.onerror = () => reject(new Error('No se pudo cargar el motor WebAssembly.'));
            document.head.appendChild(s);
        });
    }

    async function obtenerPyodide() {
        if (pyodideInstance) return pyodideInstance;
        statusEl.textContent = '(Cargando motor Python WASM...)';
        outputEl.textContent = 'Descargando intérprete de Python por única vez...';
        await cargarScript('https://cdn.jsdelivr.net/pyodide/v0.26.4/full/pyodide.js');
        pyodideInstance = await loadPyodide();
        statusEl.textContent = '(Python WASM listo)';
        return pyodideInstance;
    }

    async function obtenerSqlJs() {
        if (sqlJsModule) return sqlJsModule;
        statusEl.textContent = '(Cargando motor SQLite WASM...)';
        outputEl.textContent = 'Descargando motor SQLite por única vez...';
        await cargarScript('https://cdnjs.cloudflare.com/ajax/libs/sql.js/1.10.3/sql-wasm.js');
        sqlJsModule = await initSqlJs({
            locateFile: file => `https://cdnjs.cloudflare.com/ajax/libs/sql.js/1.10.3/${file}`
        });
        statusEl.textContent = '(SQLite WASM listo)';
        return sqlJsModule;
    }

    function ejecutarJS(codigo) {
        return new Promise((resolve) => {
            const iframe = document.createElement('iframe');
            iframe.sandbox = 'allow-scripts';
            iframe.style.display = 'none';

            const handler = (event) => {
                if (event.source !== iframe.contentWindow) return;
                window.removeEventListener('message', handler);
                iframe.remove();
                resolve(event.data.logs.join('\n') || '(Ejecutado sin salida)');
            };

            window.addEventListener('message', handler);
            iframe.srcdoc = `<script>
                const logs = [];
                console.log = (...a) => logs.push(a.map(x => typeof x === 'object' ? JSON.stringify(x) : String(x)).join(' '));
                console.error = (...a) => logs.push('Error: ' + a.join(' '));
                try { ${codigo} } catch (e) { logs.push('Error: ' + e.message); }
                parent.postMessage({ logs }, '*');
            <\/script>`;
            document.body.appendChild(iframe);
        });
    }

    window.ejecutarCodigoWasm = async function () {
        const lang = langEl.value;
        const codigo = editorEl.value;
        runBtn.disabled = true;
        runBtn.classList.add('opacity-60');
        outputEl.textContent = 'Ejecutando...';

        try {
            if (lang === 'python') {
                const pyodide = await obtenerPyodide();
                let salida = [];
                pyodide.setStdout({ batched: (msg) => salida.push(msg) });
                pyodide.setStderr({ batched: (msg) => salida.push('Error: ' + msg) });
                await pyodide.runPythonAsync(codigo);
                outputEl.textContent = salida.length ? salida.join('\n') : '(Código ejecutado sin salida)';
            } else if (lang === 'sql') {
                const SQL = await obtenerSqlJs();
                const db = new SQL.Database();
                const resultados = db.exec(codigo);
                db.close();

                if (!resultados.length) {
                    outputEl.textContent = 'Consulta ejecutada correctamente (0 filas devueltas).';
                } else {
                    const formateado = resultados.map(res => {
                        const header = res.columns.join(' | ');
                        const sep = '-'.repeat(header.length);
                        const rows = res.values.map(r => r.join(' | ')).join('\n');
                        return `${header}\n${sep}\n${rows}`;
                    }).join('\n\n');
                    outputEl.textContent = formateado;
                }
            } else {
                outputEl.textContent = await ejecutarJS(codigo);
            }
        } catch (err) {
            outputEl.textContent = 'Error:\n' + (err.message || err);
        } finally {
            runBtn.disabled = false;
            runBtn.classList.remove('opacity-60');
        }
    };
})();
</script>