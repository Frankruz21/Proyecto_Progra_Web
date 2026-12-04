@extends(
    auth()->check() && auth()->user()->tieneRol('Instructor')
        ? 'layouts.tutor'
        : 'layouts.student'
)

@section('title', 'Mis cursos')

@section('page-title', 'Mis cursos')

@section('page-subtitle', 'Explora y continúa tu aprendizaje')

@section('active-cursos', 'active')

@section('content')

<div class="student-courses-page">

    {{-- Encabezado --}}
    <div class="courses-header">
        <div>
            <h2>Mis cursos</h2>
            <p>Todos tus cursos en un solo lugar. ¡Continúa aprendiendo!</p>
        </div>

        <div class="courses-header-icon">
            <i class="bi bi-book-half"></i>
        </div>
    </div>

    {{-- Estadísticas --}}
    <div class="courses-stats">

        <div class="course-stat-card">
            <div class="course-stat-icon blue">
                <i class="bi bi-collection"></i>
            </div>
            <div>
                <span class="stat-label">Total de cursos</span>
                <h3>{{ $stats['total'] }}</h3>
            </div>
        </div>

        <div class="course-stat-card">
            <div class="course-stat-icon green">
                <i class="bi bi-play-circle"></i>
            </div>
            <div>
                <span class="stat-label">En progreso</span>
                <h3>{{ $stats['progress'] }}</h3>
            </div>
        </div>

        <div class="course-stat-card">
            <div class="course-stat-icon purple">
                <i class="bi bi-check-circle"></i>
            </div>
            <div>
                <span class="stat-label">Completados</span>
                <h3>{{ $stats['completed'] }}</h3>
            </div>
        </div>

        <div class="course-stat-card">
            <div class="course-stat-icon orange">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <span class="stat-label">Pendientes</span>
                <h3>{{ $stats['pending'] }}</h3>
            </div>
        </div>

    </div>

    {{-- Buscador y filtros --}}
    <div class="courses-toolbar">

        <div class="courses-search">
            <i class="bi bi-search"></i>

            <input
                type="text"
                id="courseSearch"
                placeholder="Buscar un curso..."
            >
        </div>

        <div class="courses-filters">

            <button class="course-filter active" data-filter="all">
                Todos
            </button>

            <button class="course-filter" data-filter="progress">
                En progreso
            </button>

            <button class="course-filter" data-filter="completed">
                Completados
            </button>

            <button class="course-filter" data-filter="pending">
                Pendientes
            </button>

        </div>

    </div>

    {{-- Grid de Cursos Dinámico --}}
    <div class="row g-4" id="coursesGrid">
        @php
            // Color de la tarjeta por categoría (si el curso trae color_fondo, ese tiene prioridad)
            $colores = [
                'blue'   => '#143D60',
                'green'  => '#27667B',
                'purple' => '#4A3F7A',
                'orange' => '#9A5A1F',
            ];
            $iconoDefault = '<path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />';
        @endphp

        @forelse($cursos as $c)
            <div class="col-lg-4 col-md-6 course-item"
                data-status="{{ $c['estado'] }}"
                data-name="{{ mb_strtolower($c['titulo']) }}">

                <x-course-card
                    :titulo="$c['titulo']"
                    :descripcion="$c['descripcion'] ?: 'Sin descripción'"
                    :categoria="$c['categoria']"
                    :colorFondo="$c['color_fondo'] ?: $colores[$c['color']]"
                    :icono="$c['icono_svg'] ?: $iconoDefault"
                    :cursoId="$c['id']"
                    :ruta="route('student.aula', $c['id'])"
                    :duracionHoras="$c['horas'] ?? 0"
                    :progreso="$c['porcentaje']"
                    :imagen="$c['imagen']"
                    :estado="$c['estado'] === 'completed' ? 'Completado' : ($c['estado'] === 'progress' ? 'En progreso' : 'Pendiente')"
                    :estadoClave="$c['estado']"
                    :mostrarCategoria="true"
                    :mostrarEstado="true"
                    :mostrarProgreso="true"
                    :mostrarInstructor="true"
                    :instructor="$c['instructor']"
                    :textoBoton="$c['estado'] === 'completed' ? 'Ver curso' : ($c['estado'] === 'progress' ? 'Continuar aprendiendo' : 'Iniciar curso')"
                />
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-journal-x text-muted" style="font-size: 4rem;"></i>
                <h4 class="mt-3 text-muted">No tienes cursos inscritos</h4>
                <p class="text-muted">Explora el catálogo para matricularte en un curso</p>
            </div>
        @endforelse

        {{-- Estado vacío para los filtros --}}
        <div class="col-12 text-center py-5" id="coursesEmpty" style="display: none;">
            <i class="bi bi-search text-muted" style="font-size: 4rem;"></i>
            <h4 class="mt-3 text-muted">No encontramos cursos</h4>
            <p class="text-muted">Intenta buscar con otro nombre o filtro</p>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .student-courses-page {
        padding-bottom: 25px;
    }

    .courses-header {
        background: linear-gradient(135deg, #143D60, #27667B);
        border-radius: 22px;
        padding: 28px 32px;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
        position: relative;
        overflow: hidden;
    }

    .courses-header h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .courses-header p {
        margin: 0;
        opacity: .85;
        font-size: 14px;
    }

    .courses-header-icon {
        width: 75px;
        height: 75px;
        background: rgba(255,255,255,.15);
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 22px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 35px;
        z-index: 1;
    }

    .courses-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 25px;
    }

    .course-stat-card {
        background: white;
        border-radius: 18px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 4px 15px rgba(20,61,96,.05);
        border: 1px solid #edf1f5;
    }

    .course-stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }

    .course-stat-icon.blue { background: #e7f1fa; color: #143D60; }
    .course-stat-icon.green { background: #eaf5e2; color: #5c8b3d; }
    .course-stat-icon.purple { background: #f0eaff; color: #7856b5; }
    .course-stat-icon.orange { background: #fff0df; color: #d88937; }

    .stat-label {
        color: #718096;
        font-size: 12px;
        display: block;
        margin-bottom: 5px;
    }

    .course-stat-card h3 {
        margin: 0;
        font-size: 25px;
        font-weight: 700;
        color: #143D60;
    }

    .courses-toolbar {
        background: white;
        border: 1px solid #edf1f5;
        border-radius: 18px;
        padding: 18px;
        margin-bottom: 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }

    .courses-search {
        position: relative;
        width: 300px;
        max-width: 100%;
    }

    .courses-search i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #8a99a8;
    }

    .courses-search input {
        width: 100%;
        padding: 11px 15px 11px 42px;
        border: 1px solid #e3e9ef;
        border-radius: 12px;
        outline: none;
        font-size: 13px;
        transition: .2s;
    }

    .courses-search input:focus {
        border-color: #27667B;
        box-shadow: 0 0 0 3px rgba(39,102,123,.1);
    }

    .courses-filters {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .course-filter {
        border: 1px solid #e5eaf0;
        background: #fff;
        color: #718096;
        padding: 9px 15px;
        border-radius: 10px;
        font-size: 12px;
        font-weight: 600;
        transition: .2s;
    }

    .course-filter:hover {
        border-color: #27667B;
        color: #27667B;
    }

    .course-filter.active {
        background: #143D60;
        color: white;
        border-color: #143D60;
    }

    .courses-section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .courses-section-heading h3 {
        font-size: 19px;
        color: #143D60;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .courses-section-heading p {
        font-size: 13px;
        color: #8492a6;
        margin: 0;
    }

    .courses-count {
        color: #718096;
        background: white;
        border: 1px solid #edf1f5;
        padding: 9px 13px;
        border-radius: 10px;
        font-size: 12px;
    }

    .courses-count i {
        margin-right: 5px;
        color: #27667B;
    }

    @media (max-width: 1100px) {
        .courses-stats { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 768px) {
        .courses-header { padding: 23px; }
        .courses-header h2 { font-size: 22px; }
        .courses-header-icon { width: 60px; height: 60px; font-size: 27px; }
        .courses-toolbar { align-items: stretch; }
        .courses-search { width: 100%; }
        .courses-filters { width: 100%; }
        .course-filter { flex: 1; }
    }

    @media (max-width: 480px) {
        .courses-stats { grid-template-columns: 1fr 1fr; gap: 10px; }
        .course-stat-card { padding: 14px; gap: 10px; }
        .course-stat-icon { width: 40px; height: 40px; font-size: 18px; }
        .course-stat-card h3 { font-size: 21px; }
        .stat-label { font-size: 10px; }
        .courses-section-heading { align-items: flex-start; gap: 10px; }
        .courses-count { white-space: nowrap; }
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('courseSearch');
    const filterButtons = document.querySelectorAll('.course-filter');
    const courseItems = document.querySelectorAll('.course-item');
    const emptyState = document.getElementById('coursesEmpty');
    const coursesCount = document.getElementById('coursesCount');

    let activeFilter = 'all';

    function filterCourses() {
        const searchText = searchInput.value.toLowerCase().trim();
        let visibleCourses = 0;

        courseItems.forEach(item => {
            const courseName = item.dataset.name;
            const courseStatus = item.dataset.status;

            const matchesSearch = courseName.includes(searchText);
            const matchesFilter = activeFilter === 'all' || courseStatus === activeFilter;
            const shouldShow = matchesSearch && matchesFilter;

            item.style.display = shouldShow ? '' : 'none';

            if (shouldShow) visibleCourses++;
        });
        if (coursesCount) {
            coursesCount.textContent = visibleCourses + (visibleCourses === 1 ? ' curso' : ' cursos');
        }
        emptyState.style.display = visibleCourses === 0 ? 'block' : 'none';
    }
    searchInput.addEventListener('input', filterCourses);
    filterButtons.forEach(button => {

        button.addEventListener('click', function () {
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
            activeFilter = this.dataset.filter;
            filterCourses();
        });
    });
});
</script>
@endpush