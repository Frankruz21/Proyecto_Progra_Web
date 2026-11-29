
@extends('layouts.public')

@section('title', 'Catálogo de Cursos | UniLearning')

@section('content')

<style>
    .catalog-page {
        background: #F5F7FA;
        min-height: 100vh;
        padding-bottom: 60px;
    }

    .catalog-hero {
        background: linear-gradient(135deg, #143D60 0%, #27667B 100%);
        color: white;
        padding: 65px 20px 85px;
        position: relative;
        overflow: hidden;
    }

    .catalog-hero::before {
        content: "";
        position: absolute;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        background: rgba(160, 200, 120, .12);
        top: -150px;
        right: -80px;
    }

    .catalog-hero::after {
        content: "";
        position: absolute;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(221, 235, 157, .08);
        bottom: -120px;
        left: -50px;
    }

    .catalog-hero-content {
        position: relative;
        z-index: 2;
        max-width: 1100px;
        margin: auto;
    }

    .catalog-eyebrow {
        color: #DDEB9D;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-size: .85rem;
        margin-bottom: 15px;
    }

    .catalog-title {
        font-size: clamp(2rem, 5vw, 3.5rem);
        font-weight: 800;
        line-height: 1.15;
        margin-bottom: 20px;
    }

    .catalog-description {
        color: rgba(255,255,255,.85);
        max-width: 650px;
        font-size: 1.1rem;
        line-height: 1.7;
    }

    .catalog-search-wrapper {
        max-width: 800px;
        margin: -35px auto 0;
        position: relative;
        z-index: 5;
        padding: 0 20px;
    }

    .catalog-search-box {
        background: white;
        padding: 12px;
        border-radius: 18px;
        box-shadow: 0 12px 35px rgba(20,61,96,.12);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .catalog-search-box .search-icon {
        color: #27667B;
        font-size: 1.3rem;
        padding-left: 10px;
    }

    .catalog-search-box input {
        border: none;
        box-shadow: none !important;
        flex: 1;
        padding: 13px 5px;
        font-size: 1rem;
    }

    .catalog-search-box input:focus {
        outline: none;
    }

    .catalog-search-box button {
        background: #143D60;
        color: white;
        border: none;
        border-radius: 12px;
        padding: 13px 25px;
        font-weight: 600;
        transition: .2s;
    }

    .catalog-search-box button:hover {
        background: #27667B;
    }

    .catalog-container {
        max-width: 1250px;
        margin: auto;
        padding: 45px 20px 0;
    }

    .catalog-heading {
        margin-bottom: 30px;
    }

    .catalog-heading h2 {
        color: #17324D;
        font-weight: 800;
        font-size: 1.8rem;
        margin-bottom: 8px;
    }

    .catalog-heading p {
        color: #667085;
        margin: 0;
    }

    .catalog-filter-panel {
        background: white;
        border: 1px solid #E8EDF2;
        border-radius: 16px;
        padding: 22px;
        margin-bottom: 30px;
        box-shadow: 0 4px 15px rgba(20,61,96,.04);
    }

    .catalog-filter-label {
        display: block;
        color: #17324D;
        font-weight: 700;
        font-size: .85rem;
        margin-bottom: 9px;
    }

    .catalog-filter-panel .form-select {
        border: 1px solid #E0E6ED;
        border-radius: 10px;
        padding: 11px 13px;
        color: #667085;
        font-size: .92rem;
    }

    .catalog-filter-panel .form-select:focus {
        border-color: #27667B;
        box-shadow: 0 0 0 .2rem rgba(39,102,123,.12);
    }

    .catalog-results-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 22px;
    }

    .catalog-results-count {
        color: #667085;
        font-size: .95rem;
    }

    .catalog-results-count strong {
        color: #143D60;
    }

    .catalog-course-card {
        height: 100%;
        border: 1px solid #E8EDF2;
        border-radius: 18px;
        overflow: hidden;
        background: white;
        transition: transform .25s, box-shadow .25s;
        position: relative;
    }

    .catalog-course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(20,61,96,.12);
    }

    .catalog-course-image {
        height: 205px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .catalog-course-image i {
        font-size: 4.5rem;
        color: rgba(255,255,255,.9);
    }

    .course-bg-blue {
        background: linear-gradient(135deg, #143D60, #27667B);
    }

    .course-bg-green {
        background: linear-gradient(135deg, #6D9A58, #A0C878);
    }

    .course-bg-purple {
        background: linear-gradient(135deg, #6254A4, #A69AE2);
    }

    .course-bg-orange {
        background: linear-gradient(135deg, #C87939, #F0B56E);
    }

    .course-bg-teal {
        background: linear-gradient(135deg, #277B77, #74C5B6);
    }

    .course-bg-dark {
        background: linear-gradient(135deg, #26364A, #60758B);
    }

    .catalog-featured-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        background: #DDEB9D;
        color: #17324D;
        padding: 6px 12px;
        border-radius: 50px;
        font-size: .75rem;
        font-weight: 800;
    }

    .catalog-level-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(255,255,255,.95);
        color: #27667B;
        padding: 6px 12px;
        border-radius: 50px;
        font-size: .75rem;
        font-weight: 700;
    }

    .catalog-course-body {
        padding: 22px;
    }

    .catalog-category {
        color: #27667B;
        text-transform: uppercase;
        font-size: .75rem;
        letter-spacing: 1px;
        font-weight: 800;
        margin-bottom: 10px;
    }

    .catalog-course-title {
        color: #17324D;
        font-size: 1.15rem;
        font-weight: 800;
        line-height: 1.4;
        min-height: 52px;
        margin-bottom: 12px;
    }

    .catalog-course-description {
        color: #667085;
        font-size: .9rem;
        line-height: 1.6;
        margin-bottom: 18px;
        min-height: 68px;
    }

    .catalog-instructor {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
        color: #667085;
        font-size: .85rem;
    }

    .catalog-instructor-avatar {
        width: 35px;
        height: 35px;
        background: #DDEB9D;
        color: #143D60;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        font-weight: 800;
    }

    .catalog-course-meta {
        display: flex;
        gap: 18px;
        flex-wrap: wrap;
        color: #667085;
        font-size: .82rem;
        padding-bottom: 18px;
        border-bottom: 1px solid #E8EDF2;
    }

    .catalog-course-meta span {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .catalog-course-meta i {
        color: #27667B;
    }

    .catalog-course-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding-top: 18px;
    }

    .catalog-price {
        color: #143D60;
        font-size: 1.4rem;
        font-weight: 800;
    }

    .catalog-price small {
        display: block;
        font-size: .72rem;
        font-weight: 500;
        color: #667085;
    }

    .catalog-btn-detail {
        background: #143D60;
        color: white;
        border-radius: 10px;
        text-decoration: none;
        padding: 10px 15px;
        font-weight: 700;
        font-size: .85rem;
        transition: .2s;
    }

    .catalog-btn-detail:hover {
        background: #27667B;
        color: white;
    }

    .catalog-empty-state {
        background: white;
        padding: 60px 25px;
        text-align: center;
        border-radius: 18px;
        border: 1px dashed #CBD5E1;
    }

    .catalog-empty-state i {
        font-size: 3rem;
        color: #A0C878;
        margin-bottom: 15px;
    }

    .catalog-empty-state h3 {
        color: #17324D;
        font-weight: 800;
    }

    .catalog-empty-state p {
        color: #667085;
    }

    @media (max-width: 768px) {
        .catalog-hero {
            padding: 50px 20px 70px;
        }

        .catalog-search-box {
            flex-wrap: wrap;
        }

        .catalog-search-box button {
            width: 100%;
        }

        .catalog-course-title,
        .catalog-course-description {
            min-height: auto;
        }

        .catalog-course-footer {
            align-items: flex-start;
        }
    }
</style>

<div class="catalog-page">

    {{-- HERO DEL CATÁLOGO --}}
    <section class="catalog-hero">
        <div class="catalog-hero-content">
            <div class="catalog-eyebrow">
                <i class="bi bi-mortarboard-fill me-2"></i>
                Aprende. Crece. Avanza.
            </div>

            <h1 class="catalog-title">
                Encuentra el curso<br>
                que impulsa tu futuro
            </h1>

            <p class="catalog-description">
                Explora nuestros cursos, aprende nuevas habilidades y construye
                el futuro profesional que deseas. Tu próximo aprendizaje comienza aquí.
            </p>
        </div>
    </section>

    {{-- BUSCADOR --}}
    <div class="catalog-search-wrapper">
        <form class="catalog-search-box" action="#" method="GET">
            <i class="bi bi-search search-icon"></i>

            <input
                type="text"
                name="buscar"
                class="form-control"
                placeholder="¿Qué quieres aprender hoy?"
                aria-label="Buscar cursos"
            >

            <button type="submit">
                Buscar cursos
            </button>
        </form>
    </div>

    {{-- CONTENIDO DEL CATÁLOGO --}}
    <div class="catalog-container">

        <div class="catalog-heading">
            <h2>Explora nuestro catálogo</h2>
            <p>Descubre cursos diseñados para desarrollar tus habilidades.</p>
        </div>

        {{-- FILTROS --}}
        <div class="catalog-filter-panel">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="catalog-filter-label">
                        <i class="bi bi-grid me-1"></i>
                        Categoría
                    </label>

                    <select class="form-select" name="categoria">
                        <option value="">Todas las categorías</option>
                        <option>Programación</option>
                        <option>Diseño</option>
                        <option>Marketing</option>
                        <option>Negocios</option>
                        <option>Ofimática</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="catalog-filter-label">
                        <i class="bi bi-bar-chart me-1"></i>
                        Nivel
                    </label>

                    <select class="form-select" name="nivel">
                        <option value="">Todos los niveles</option>
                        <option>Principiante</option>
                        <option>Intermedio</option>
                        <option>Avanzado</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="catalog-filter-label">
                        <i class="bi bi-currency-dollar me-1"></i>
                        Precio
                    </label>

                    <select class="form-select" name="precio">
                        <option value="">Todos los precios</option>
                        <option>Gratis</option>
                        <option>Menos de L 500</option>
                        <option>L 500 - L 1,000</option>
                        <option>Más de L 1,000</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="catalog-filter-label">
                        <i class="bi bi-sort-down me-1"></i>
                        Ordenar por
                    </label>

                    <select class="form-select" name="orden">
                        <option>Más relevantes</option>
                        <option>Más recientes</option>
                        <option>Precio: menor a mayor</option>
                        <option>Precio: mayor a menor</option>
                    </select>
                </div>

            </div>
        </div>

        {{-- RESULTADOS --}}
        <div class="catalog-results-info">
            <div class="catalog-results-count">
                Mostrando <strong>6 cursos</strong>
            </div>
        </div>

        {{-- TARJETAS DE CURSOS --}}
        <div class="row g-4">

            {{-- CURSO 1 --}}
            <div class="col-lg-4 col-md-6">
                <div class="catalog-course-card">

                    <div class="catalog-course-image course-bg-blue">
                        <i class="bi bi-code-slash"></i>
                        <span class="catalog-featured-badge">
                            <i class="bi bi-star-fill me-1"></i> Destacado
                        </span>
                        <span class="catalog-level-badge">Principiante</span>
                    </div>

                    <div class="catalog-course-body">
                        <div class="catalog-category">Programación</div>

                        <h3 class="catalog-course-title">
                            Introducción al Desarrollo Web
                        </h3>

                        <p class="catalog-course-description">
                            Aprende los fundamentos de HTML, CSS y JavaScript
                            para comenzar a crear tus propias páginas web.
                        </p>

                        <div class="catalog-instructor">
                            <div class="catalog-instructor-avatar">JD</div>
                            <span>Instructor de ejemplo</span>
                        </div>

                        <div class="catalog-course-meta">
                            <span><i class="bi bi-clock"></i> 20 horas</span>
                            <span><i class="bi bi-play-circle"></i> Online</span>
                        </div>

                        <div class="catalog-course-footer">
                            <div class="catalog-price">
                                L 750
                                <small>Precio del curso</small>
                            </div>

                            <a href="#" class="catalog-btn-detail">
                                Ver curso <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- CURSO 2 --}}
            <div class="col-lg-4 col-md-6">
                <div class="catalog-course-card">

                    <div class="catalog-course-image course-bg-green">
                        <i class="bi bi-file-earmark-excel"></i>
                        <span class="catalog-level-badge">Principiante</span>
                    </div>

                    <div class="catalog-course-body">
                        <div class="catalog-category">Ofimática</div>

                        <h3 class="catalog-course-title">
                            Excel desde Cero
                        </h3>

                        <p class="catalog-course-description">
                            Domina las hojas de cálculo, fórmulas, funciones
                            y herramientas esenciales de Microsoft Excel.
                        </p>

                        <div class="catalog-instructor">
                            <div class="catalog-instructor-avatar">MC</div>
                            <span>Instructor de ejemplo</span>
                        </div>

                        <div class="catalog-course-meta">
                            <span><i class="bi bi-clock"></i> 15 horas</span>
                            <span><i class="bi bi-play-circle"></i> Online</span>
                        </div>

                        <div class="catalog-course-footer">
                            <div class="catalog-price">
                                L 500
                                <small>Precio del curso</small>
                            </div>

                            <a href="#" class="catalog-btn-detail">
                                Ver curso <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- CURSO 3 --}}
            <div class="col-lg-4 col-md-6">
                <div class="catalog-course-card">

                    <div class="catalog-course-image course-bg-purple">
                        <i class="bi bi-palette"></i>
                        <span class="catalog-featured-badge">
                            <i class="bi bi-star-fill me-1"></i> Destacado
                        </span>
                        <span class="catalog-level-badge">Intermedio</span>
                    </div>

                    <div class="catalog-course-body">
                        <div class="catalog-category">Diseño</div>

                        <h3 class="catalog-course-title">
                            Diseño Gráfico Digital
                        </h3>

                        <p class="catalog-course-description">
                            Aprende principios de diseño, composición, color
                            y crea piezas gráficas para medios digitales.
                        </p>

                        <div class="catalog-instructor">
                            <div class="catalog-instructor-avatar">AR</div>
                            <span>Instructor de ejemplo</span>
                        </div>

                        <div class="catalog-course-meta">
                            <span><i class="bi bi-clock"></i> 25 horas</span>
                            <span><i class="bi bi-play-circle"></i> Online</span>
                        </div>

                        <div class="catalog-course-footer">
                            <div class="catalog-price">
                                L 1,200
                                <small>Precio del curso</small>
                            </div>

                            <a href="#" class="catalog-btn-detail">
                                Ver curso <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- CURSO 4 --}}
            <div class="col-lg-4 col-md-6">
                <div class="catalog-course-card">

                    <div class="catalog-course-image course-bg-orange">
                        <i class="bi bi-megaphone"></i>
                        <span class="catalog-level-badge">Principiante</span>
                    </div>

                    <div class="catalog-course-body">
                        <div class="catalog-category">Marketing</div>

                        <h3 class="catalog-course-title">
                            Marketing Digital para Emprendedores
                        </h3>

                        <p class="catalog-course-description">
                            Conoce las estrategias digitales que pueden ayudarte
                            a posicionar y hacer crecer tu negocio.
                        </p>

                        <div class="catalog-instructor">
                            <div class="catalog-instructor-avatar">LM</div>
                            <span>Instructor de ejemplo</span>
                        </div>

                        <div class="catalog-course-meta">
                            <span><i class="bi bi-clock"></i> 18 horas</span>
                            <span><i class="bi bi-play-circle"></i> Online</span>
                        </div>

                        <div class="catalog-course-footer">
                            <div class="catalog-price">
                                L 900
                                <small>Precio del curso</small>
                            </div>

                            <a href="#" class="catalog-btn-detail">
                                Ver curso <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- CURSO 5 --}}
            <div class="col-lg-4 col-md-6">
                <div class="catalog-course-card">

                    <div class="catalog-course-image course-bg-teal">
                        <i class="bi bi-database"></i>
                        <span class="catalog-level-badge">Intermedio</span>
                    </div>

                    <div class="catalog-course-body">
                        <div class="catalog-category">Programación</div>

                        <h3 class="catalog-course-title">
                            Bases de Datos SQL
                        </h3>

                        <p class="catalog-course-description">
                            Aprende a diseñar bases de datos, crear consultas
                            SQL y administrar información de manera eficiente.
                        </p>

                        <div class="catalog-instructor">
                            <div class="catalog-instructor-avatar">PG</div>
                            <span>Instructor de ejemplo</span>
                        </div>

                        <div class="catalog-course-meta">
                            <span><i class="bi bi-clock"></i> 30 horas</span>
                            <span><i class="bi bi-play-circle"></i> Online</span>
                        </div>

                        <div class="catalog-course-footer">
                            <div class="catalog-price">
                                L 1,000
                                <small>Precio del curso</small>
                            </div>

                            <a href="#" class="catalog-btn-detail">
                                Ver curso <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            {{-- CURSO 6 --}}
            <div class="col-lg-4 col-md-6">
                <div class="catalog-course-card">

                    <div class="catalog-course-image course-bg-dark">
                        <i class="bi bi-briefcase"></i>
                        <span class="catalog-featured-badge">
                            <i class="bi bi-star-fill me-1"></i> Destacado
                        </span>
                        <span class="catalog-level-badge">Principiante</span>
                    </div>

                    <div class="catalog-course-body">
                        <div class="catalog-category">Negocios</div>

                        <h3 class="catalog-course-title">
                            Gestión y Administración de Proyectos
                        </h3>

                        <p class="catalog-course-description">
                            Organiza, planifica y administra proyectos utilizando
                            herramientas y metodologías prácticas.
                        </p>

                        <div class="catalog-instructor">
                            <div class="catalog-instructor-avatar">EC</div>
                            <span>Instructor de ejemplo</span>
                        </div>

                        <div class="catalog-course-meta">
                            <span><i class="bi bi-clock"></i> 22 horas</span>
                            <span><i class="bi bi-play-circle"></i> Online</span>
                        </div>

                        <div class="catalog-course-footer">
                            <div class="catalog-price">
                                L 850
                                <small>Precio del curso</small>
                            </div>

                            <a href="#" class="catalog-btn-detail">
                                Ver curso <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        {{-- PAGINACIÓN VISUAL --}}
        <div class="d-flex justify-content-center mt-5">
            <nav aria-label="Paginación del catálogo">
                <ul class="pagination">
                    <li class="page-item disabled">
                        <a class="page-link" href="#">Anterior</a>
                    </li>

                    <li class="page-item active">
                        <a class="page-link" href="#">1</a>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">2</a>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">3</a>
                    </li>

                    <li class="page-item">
                        <a class="page-link" href="#">Siguiente</a>
                    </li>
                </ul>
            </nav>
        </div>

    </div>
</div>

@endsection
