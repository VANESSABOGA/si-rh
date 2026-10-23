<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Yako Africa - Plateforme</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/png" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #fff, #033f1f);
            color: #fff;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 50px;
        }

        .hero-image {
            max-width: 100%;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, .2);
        }

        .btn-custom {
            padding: 12px 30px;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #ffffff 0%, #0b6b3a 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .hero-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 50px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .15);
        }

        .hero-image {
            max-width: 100%;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, .25);
        }

        .logo-badge {
            display: inline-block;
            background: #f4b400;
            color: #0b6b3a;
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 700;
            margin-bottom: 20px;
            font-size: 14px;
            letter-spacing: 1px;
        }

        .title {
            color: #0b6b3a;
            font-weight: 800;
            line-height: 1.2;
        }

        .lead-text {
            color: #495057;
            font-size: 1.2rem;
        }

        .description {
            color: #6c757d;
            line-height: 1.8;
        }

        .btn-yako {
            background: #0b6b3a;
            border: none;
            color: #fff;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            transition: .3s;
        }

        .btn-yako:hover {
            background: #08542d;
            color: #fff;
            transform: translateY(-2px);
        }

        .stats {
            margin-top: 30px;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .stat-box {
            background: #f8f9fa;
            border-left: 4px solid #0b6b3a;
            padding: 12px 18px;
            border-radius: 10px;
        }

        .stat-box strong {
            display: block;
            color: #0b6b3a;
        }
    </style>

    <div class="container hero">

        <div class="row align-items-center g-5">

            <div class="col-lg-6 text-center">
                <img src="{{ asset('assets/images/images-2.jpg') }}" alt="Yako RH" class="hero-image">
            </div>

            <div class="col-lg-6">

                <div class="hero-card">
                    <span class="logo-badge">
                        ESPACE AGENT YAKO RH
                    </span>
                    <h1 class="display-4 title mb-4" style="font-size: 2.5rem">
                        Bienvenue sur votre espace Ressources Humaines
                    </h1>

                    <p class="lead lead-text">
                        Accédez facilement à vos informations administratives et à vos services RH.
                    </p>

                    {{-- <p class="description">
                        La plateforme Yako RH met à votre disposition un espace personnel sécurisé
                        vous permettant de consulter et mettre à jour vos informations, suivre vos
                        demandes administratives et interagir plus efficacement avec la Direction des
                        Ressources Humaines.
                    </p> --}}

                    <p class="description">
                        Retrouvez en un seul endroit vos informations professionnelles, vos demandes
                        de congés, vos documents administratifs, vos évaluations ainsi que les
                        différentes démarches liées à votre parcours au sein de Yako Africa.
                    </p>

                    <p class="description">
                        Notre objectif est de simplifier vos démarches, améliorer votre expérience
                        collaborateur et renforcer la proximité entre les agents et les équipes RH.
                    </p>

                    <div class="mt-4">

                        @guest
                            <a href="{{ route('login') }}" class="btn btn-yako btn-lg">
                                Se connecter
                            </a>
                        @else
                            <a href="{{ url('/home') }}" class="btn btn-yako btn-lg">
                                Accéder à la plateforme
                            </a>
                        @endguest

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>


</html>
