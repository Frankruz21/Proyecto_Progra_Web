
@extends('layouts.public')

@section('title', 'Detalle del Curso | UniLearning')

@section('content')

<style>
    .course-detail-page {
        background: #F5F7FA;
        padding-bottom: 60px;
    }

    .detail-hero {
        background: linear-gradient(135deg, #143D60, #27667B);
        color: white;
        padding: 55px 20px;
    }

    .detail-container {
        max-width: 1200px;
        margin: auto;
        padding: 0 20px;
    }

    .detail-breadcrumb {
        color: rgba(255,255,255,.7);
        font-size: .9rem;
        margin-bottom: 25px;
    }

    .detail-breadcrumb a {
        color: #DDEB9D;
        text-decoration: none;
    }

    .detail-breadcrumb a:hover {
        text-decoration: underline;
    }

    .detail-category {
        color: #DDEB9D;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        font-weight: 800;
        font-size: .8rem;
        margin-bottom: 12px;
    }

    .detail-title {
        font-size: clamp(2rem, 5vw, 3rem);
        font-weight: 800;
        line-height: 1.2;
        margin-bottom: 20px;
    }

    .detail-description-short {
        max-width: 700px;
        color: rgba(255,255,255,.85);
        font-size: 1.1rem;
        line-height: 1.7;
    }

    .detail-info-row {
        display: flex;
        gap: 25px;
        flex-wrap: wrap;
        margin-top: 25px;
        color: rgba(255,255,255,.9);
    }

    .detail-info-row span {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-info-row i {
        color: #DDEB9D;
    }

    .detail-main {
        max-width: 1200px;
        margin: -30px auto 0;
        padding: 0 20px;
        position: relative;
        z-index: 2;
    }

    .detail-content-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 35px rgba(20,61,96,.08);
    }

    .detail-section {
        margin-bottom: 35px;
    }

    .detail-section:last-child {
        margin-bottom: 0;
    }

    .detail-section-title {
        color: #143D60;
        font-size: 1.5rem;
        font-weight: 800;
        margin-bottom: 18px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .detail-section-title i {
        color: #27667B;
    }

    .detail-text {
        color: #667085;
        line-height: 1.8;
        font-size: .97rem;
    }

    .detail-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .detail-list li {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        color: #667085;
        margin-bottom: 13px;
        line-height: 1.6;
    }

    .detail-list li i {
        color: #A0C878;
        font-size: 1.1rem;
        margin-top: 3px;
    }

    .detail-sidebar {
        position: sticky;
        top: 100px;
    }

    .detail-purchase-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 10px 35px rgba(20,61,96,.08);
        border: 1px solid #E8EDF2;
    }

    .detail-course-cover {
        height: 240px;
        background: linear-gradient(135deg, #143D60, #27667B);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }

    .detail-course-cover i {
        font-size: 5rem;
        color: rgba(255,255,255,.9);
    }

    .detail-cover-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: #DDEB9D;
        color: #143D60;
        border-radius: 50px;
        padding: 7px 12px;
        font-size: .75rem;
        font-weight: 800;
    }

    .detail-purchase-body {
        padding: 25px;
    }

    .detail-price {
        color: #143D60;
        font-size: 2rem;
        font-weight: 900;
        margin-bottom: 5px;
    }

    .detail-price-note {
        color: #667085;
        font-size: .85rem;
        margin-bottom: 20px;
    }

    .detail-enroll-btn {
        width: 100%;
        display: block;
        background: #143D60;
        color: white;
        border: none;
        text-decoration: none;
        text-align: center;
        border-radius: 12px;
        padding: 15px;
        font-weight: 800;
        font-size: 1rem;
        transition: .2s;
        margin-bottom: 12px;
    }

    .detail-enroll-btn:hover {
        background: #27667B;
        color: white;
        transform: translateY(-2px);
    }

    .detail-cart-btn {
        width: 100%;
        display: block;
        background: white;
        color: #143D60;
        border: 2px solid #143D60;
        text-decoration: none;
        text-align: center;
        border-radius: 12px;
        padding: 13px;
        font-weight: 800;
        transition: .2s;
    }

    .detail-cart-btn:hover {
        background: #F5F7FA;
        color: #27667B;
    }

    .detail-includes {
        margin-top: 25px;
    }

    .detail-includes h4 {
        color: #143D60;
        font-weight: 800;
        font-size: 1rem;
        margin-bottom: 15px;
    }

    .detail-includes ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .detail-includes li {
        color: #667085;
        font-size: .9rem;
        margin-bottom: 12px;
        display: flex;
        gap: 10px;
    }

    .detail-includes li i {
        color: #27667B;
    }

    .detail-instructor-card {
        background: #F5F7FA;
        border: 1px solid #E8EDF2;
        border-radius: 16px;
        padding: 22px;
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .detail-instructor-avatar {
        width: 70px;
        height: 70px;
        min-width: 70px;
        border-radius: 50%;
        background: #DDEB9D;
        color: #143D60;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: 900;
    }

    .detail-instructor-info h4 {
        color: #143D60;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .detail-instructor-info p {
        color: #667085;
        margin: 0;
        font-size: .9rem;
    }

    .detail-module {
        border: 1px solid #E8EDF2;
        border-radius: 13px;
        margin-bottom: 12px;
        overflow: hidden;
    }

    .detail-module-header {
        background: #F5F7FA;
        padding: 17px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .detail-module-header h4 {
        color: #143D60;
        font-size: 1rem;
        font-weight: 800;
        margin: 0;
    }

    .detail-module-header span {
        color: #667085;
        font-size: .8rem;
        white-space: nowrap;
    }

    .detail-module-lessons {
        padding: 15px 20px;
    }

    .detail-lesson {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 0;
        color: #667085;
        border-bottom: 1px solid #F0F2F5;
        font-size: .9rem;
    }

    .detail-lesson:last-child {
        border-bottom: none;
    }

    .detail-lesson i {
        color: #27667B;
    }

    .detail-lesson-duration {
        margin-left: auto;
        font-size: .8rem;
        white-space: nowrap;
    }

    .detail-requirements-box {
        background: #F5F7FA;
        border-radius: 15px;
        padding: 22px;
    }

    .detail-requirements-box .detail-list li:last-child {
        margin-bottom: 0;
    }

    .detail-back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #27667B;
        text-decoration: none;
        font-weight: 700;
        margin-bottom: 25px;
    }

    .detail-back-link:hover {
        color: #143D60;
    }

    @media (max-width: 991px) {
        .detail-sidebar {
            position: static;
            margin-top: 30px;
        }
    }

    @media (max-width: 768px) {
        .detail-hero {
            padding: 40px 20px 65px;
        }

        .detail-content-card {
            padding: 22px;
        }

        .detail-info-row {
            gap: 15px;
        }

        .detail-module-header {
            align-items: flex-start;
            flex-direction: column;
        }

        .detail-instructor-card {
            align-items: flex-start;
        }
    }
</style>

<div class="course-detail-page">

    {{-- HERO --}}
    <section class="detail-hero">
        <div class="detail-container">

            <div class="detail-breadcrumb">
                <a href="/">Inicio</a>
                <span class="mx-2">/</span>
                <a href="#">Catálogo</a>
                <span class="mx-2">/</span>
                <span>Detalle del curso</span>
            </div>

            <div class="detail-category">
                Programación
            </div>

            <h1 class="detail-title">
                Introducción al Desarrollo Web
            </h1>

            <p class="detail-description-short">
                Aprende desde cero a crear páginas web modernas utilizando
                HTML, CSS y JavaScript, desarrollando tus habilidades para
                comenzar en el mundo del desarrollo web.
            </p>

            <div class="detail-info-row">
                <span>
                    <i class="bi bi-bar-chart-fill"></i>
                    Principiante
                </span>

                <span>
                    <i class="bi bi-clock-fill"></i>
                    20 horas
                </span>

                <span>
                    <i class="bi bi-play-circle-fill"></i>
                    Curso online
                </span>

                <span>
                    <i class="bi bi-patch-check-fill"></i>
                    Certificado
                </span>
            </div>

        </div>
    </section>

    {{-- CONTENIDO --}}
    <div class="detail-main">
        <div class="row g-4">

            {{-- COLUMNA PRINCIPAL --}}
            <div class="col-lg-8">

                <div class="detail-content-card">

                    {{-- DESCRIPCIÓN --}}
                    <section class="detail-section">
                        <h2 class="detail-section-title">
                            <i class="bi bi-book"></i>
                            Sobre este curso
                        </h2>

                        <p class="detail-text">
                            Este curso está diseñado para personas que desean
                            dar sus primeros pasos en el desarrollo web.
                            Aprenderás los conceptos fundamentales que permiten
                            construir páginas web y comprender cómo funciona
                            la tecnología detrás de los sitios que utilizamos
                            todos los días.
                        </p>

                        <p class="detail-text">
                            A través de explicaciones, ejemplos y ejercicios
                            prácticos, podrás construir tus primeras páginas
                            utilizando HTML, aplicar estilos con CSS e
                            incorporar interactividad con JavaScript.
                        </p>
                    </section>

                    {{-- OBJETIVOS --}}
                    <section class="detail-section">
                        <h2 class="detail-section-title">
                            <i class="bi bi-bullseye"></i>
                            ¿Qué aprenderás?
                        </h2>

                        <ul class="detail-list">
                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Comprender los fundamentos de la estructura de una página web.</span>
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Crear contenido utilizando HTML.</span>
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Diseñar páginas web utilizando CSS.</span>
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Agregar interactividad básica mediante JavaScript.</span>
                            </li>

                            <li>
                                <i class="bi bi-check-circle-fill"></i>
                                <span>Construir un pequeño proyecto web desde cero.</span>
                            </li>
                        </ul>
                    </section>

                    {{-- INSTRUCTOR --}}
                    <section class="detail-section">
                        <h2 class="detail-section-title">
                            <i class="bi bi-person-video3"></i>
                            Tu instructor
                        </h2>

                        <div class="detail-instructor-card">
                            <div class="detail-instructor-avatar">
                                JD
                            </div>

                            <div class="detail-instructor-info">
                                <h4>Instructor de ejemplo</h4>
                                <p>
                                    Especialista en desarrollo web y tecnologías digitales.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- CONTENIDO --}}
                    <section class="detail-section">
                        <h2 class="detail-section-title">
                            <i class="bi bi-list-check"></i>
                            Contenido del curso
                        </h2>

                        <p class="detail-text mb-4">
                            Conoce los módulos y las lecciones que forman parte
                            de este curso.
                        </p>

                        {{-- MÓDULO 1 --}}
                        <div class="detail-module">
                            <div class="detail-module-header">
                                <h4>
                                    Módulo 1: Fundamentos de la Web
                                </h4>

                                <span>3 lecciones · 3 horas</span>
                            </div>

                            <div class="detail-module-lessons">
                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Introducción al desarrollo web</span>
                                    <span class="detail-lesson-duration">45 min</span>
                                </div>

                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>¿Cómo funciona Internet?</span>
                                    <span class="detail-lesson-duration">60 min</span>
                                </div>

                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Herramientas para desarrollar</span>
                                    <span class="detail-lesson-duration">75 min</span>
                                </div>
                            </div>
                        </div>

                        {{-- MÓDULO 2 --}}
                        <div class="detail-module">
                            <div class="detail-module-header">
                                <h4>
                                    Módulo 2: HTML
                                </h4>

                                <span>3 lecciones · 5 horas</span>
                            </div>

                            <div class="detail-module-lessons">
                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Estructura básica de HTML</span>
                                    <span class="detail-lesson-duration">90 min</span>
                                </div>

                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Elementos y etiquetas</span>
                                    <span class="detail-lesson-duration">90 min</span>
                                </div>

                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Formularios y enlaces</span>
                                    <span class="detail-lesson-duration">120 min</span>
                                </div>
                            </div>
                        </div>

                        {{-- MÓDULO 3 --}}
                        <div class="detail-module">
                            <div class="detail-module-header">
                                <h4>
                                    Módulo 3: CSS
                                </h4>

                                <span>3 lecciones · 6 horas</span>
                            </div>

                            <div class="detail-module-lessons">
                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Introducción a CSS</span>
                                    <span class="detail-lesson-duration">90 min</span>
                                </div>

                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Colores, fuentes y estilos</span>
                                    <span class="detail-lesson-duration">120 min</span>
                                </div>

                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Diseño adaptable</span>
                                    <span class="detail-lesson-duration">150 min</span>
                                </div>
                            </div>
                        </div>

                        {{-- MÓDULO 4 --}}
                        <div class="detail-module">
                            <div class="detail-module-header">
                                <h4>
                                    Módulo 4: JavaScript y Proyecto
                                </h4>

                                <span>3 lecciones · 6 horas</span>
                            </div>

                            <div class="detail-module-lessons">
                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Fundamentos de JavaScript</span>
                                    <span class="detail-lesson-duration">120 min</span>
                                </div>

                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Eventos e interactividad</span>
                                    <span class="detail-lesson-duration">120 min</span>
                                </div>

                                <div class="detail-lesson">
                                    <i class="bi bi-play-circle"></i>
                                    <span>Proyecto final</span>
                                    <span class="detail-lesson-duration">120 min</span>
                                </div>
                            </div>
                        </div>

                    </section>

                    {{-- REQUISITOS --}}
                    <section class="detail-section">
                        <h2 class="detail-section-title">
                            <i class="bi bi-clipboard-check"></i>
                            Requisitos
                        </h2>

                        <div class="detail-requirements-box">
                            <ul class="detail-list">
                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>No se requiere experiencia previa en programación.</span>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Contar con una computadora y conexión a Internet.</span>
                                </li>

                                <li>
                                    <i class="bi bi-check-circle-fill"></i>
                                    <span>Disposición para aprender y practicar.</span>
                                </li>
                            </ul>
                        </div>
                    </section>

                </div>

            </div>

            {{-- SIDEBAR DE COMPRA --}}
            <div class="col-lg-4">

                <div class="detail-sidebar">

                    <div class="detail-purchase-card">

                        <div class="detail-course-cover">
                            <i class="bi bi-code-slash"></i>

                            <span class="detail-cover-badge">
                                <i class="bi bi-star-fill me-1"></i>
                                Curso destacado
                            </span>
                        </div>

                        <div class="detail-purchase-body">

                            <div class="detail-price">
                                L 750.00
                            </div>

                            <div class="detail-price-note">
                                Pago único · Acceso al curso
                            </div>

                            <a href="#" class="detail-enroll-btn">
                                <i class="bi bi-cart-check me-2"></i>
                                Inscribirme ahora
                            </a>

                            <a href="#" class="detail-cart-btn">
                                <i class="bi bi-cart-plus me-2"></i>
                                Agregar al carrito
                            </a>

                            <div class="detail-includes">
                                <h4>Este curso incluye:</h4>

                                <ul>
                                    <li>
                                        <i class="bi bi-play-circle"></i>
                                        <span>Contenido en línea</span>
                                    </li>

                                    <li>
                                        <i class="bi bi-clock"></i>
                                        <span>20 horas de contenido</span>
                                    </li>

                                    <li>
                                        <i class="bi bi-infinity"></i>
                                        <span>Acceso al contenido</span>
                                    </li>

                                    <li>
                                        <i class="bi bi-file-earmark-arrow-down"></i>
                                        <span>Recursos descargables</span>
                                    </li>

                                    <li>
                                        <i class="bi bi-patch-check"></i>
                                        <span>Certificado de finalización</span>
                                    </li>
                                </ul>
                            </div>

                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- VOLVER AL CATÁLOGO --}}
        <div class="mt-4">
            <a href="#" class="detail-back-link">
                <i class="bi bi-arrow-left"></i>
                Volver al catálogo
            </a>
        </div>

    </div>

</div>

@endsection
