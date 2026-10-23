<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Yako Africa RH</title>

    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}">


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style-sirh.css') }}">

</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">

            <a class="navbar-brand" href="#">
                <img src="{{ asset('assets/images/logo.png') }}">
            </a>

            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>



            <div class="collapse navbar-collapse" id="menu">
                <div class="ms-auto text-white d-flex align-items-center gap-3">
                    <div class="vr bg-white"></div>
                    <div class="text-end">
                        <div class="fw-bold" id="date">
                        </div>

                        <div class="small" id="heure">
                        </div>
                    </div>


                </div>
            </div>
        </div>

    </nav>


    <section class="hero">

        <div class="container">


            <div class="hero-card shadow-lg">
                <div class="hero-box">
                    <div class="row align-items-center g-5">


                        <!-- IMAGE -->
                        <div class="col-lg-5 text-center">

                            <div class="image-wrapper">

                                <img src="{{ asset('assets/images/images-2.jpg') }}" class="img-fluid hero-img">



                            </div>

                        </div>



                        <!-- CONTENU -->
                        <div class="col-lg-7">


                            <div class="badge-yako mb-3">

                                <i class="bi bi-bar-chart-line-fill"></i>
                                Baromètre Social 2026

                            </div>


                            <h1 class="hero-title">

                                Construisons ensemble
                                <span>le futur de Yako Africa</span>

                            </h1>


                            <p class="hero-text">

                                Votre avis contribue à améliorer durablement
                                la qualité de vie au travail chez
                                <strong>Yako Africa.</strong>

                            </p>


                            <p class="intro-lede">

                                Dans notre ambition de compter parmi les leaders
                                de l'Assurance Vie en Côte d'Ivoire, et bientôt
                                dans toute l'Afrique, nous souhaitons comprendre
                                vos expériences, vos idées et vos attentes afin
                                d'améliorer ensemble notre environnement de travail.

                            </p>



                            <div class="row g-3 mt-4">


                                <div class="col-md-4">

                                    <div class="info-card">

                                        <i class="bi bi-shield-lock-fill"></i>

                                        <h6>
                                            Confidentialité
                                        </h6>

                                        <small>
                                            Réponses strictement anonymes
                                        </small>

                                    </div>

                                </div>



                                <div class="col-md-4">

                                    <div class="info-card">

                                        <i class="bi bi-person-check-fill"></i>

                                        <h6>
                                            Participants
                                        </h6>

                                        <small>
                                            Collaborateurs +3 mois d'ancienneté
                                        </small>

                                    </div>

                                </div>



                                <div class="col-md-4">

                                    <div class="info-card">

                                        <i class="bi bi-clock-fill"></i>

                                        <h6>
                                            Rapide
                                        </h6>

                                        <small>
                                            5 minutes · 23 questions
                                        </small>

                                    </div>

                                </div>


                            </div>



                            <div class="text-center mt-5">

                                <button class="btn-start" id="startBtn">

                                    <i class="bi bi-play-circle-fill me-2"></i>

                                    Commencer le sondage

                                </button>
                                {{-- <a href="{{ route('barometres') }}" class="btn btn-start">

                                    <i class="bi bi-play-circle-fill"></i>

                                    Baromètre 2023

                                </a> --}}

                            </div>


                        </div>


                    </div>


                </div>
            </div>

        </div>

    </section>



    <footer class="text-center">

        © {{ date('Y') }} Yako Africa - Plateforme RH

    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function afficherDateHeure() {
            const maintenant = new Date();

            const optionsDate = {
                weekday: 'long',
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            };


            const date = maintenant.toLocaleDateString(
                'fr-FR',
                optionsDate
            );


            const heure = maintenant.toLocaleTimeString(
                'fr-FR', {
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                }
            );


            document.getElementById('date').innerHTML =
                date.charAt(0).toUpperCase() + date.slice(1);


            document.getElementById('heure').innerHTML =
                heure;


        }



        setInterval(afficherDateHeure, 1000);

        afficherDateHeure();


        //if startBtn is clicked
        document.getElementById('startBtn').addEventListener('click', function() {
            //redirect to barometres page
           
            window.location.href = "{{ route('questionnaire.barometres') }}";
        })
    </script>

</body>

</html>
