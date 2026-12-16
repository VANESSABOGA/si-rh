<!doctype html>
<html lang="fr">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="{{ asset('assets/images/favicon.png') }}" type="image/png" />

    <!--plugins CSS-->
    <link href="{{ asset('assets/plugins/vectormap/jquery-jvectormap-2.0.2.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/fancy-file-uploader/fancy_fileupload.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/Drag-And-Drop/dist/imageuploadify.min.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/plugins/datatable/css/dataTables.bootstrap5.min.css') }}" rel="stylesheet" />

    <!-- loader-->
    <link href="{{ asset('assets/css/pace.min.css') }}" rel="stylesheet" />
    <script src="{{ asset('assets/js/pace.min.js') }}"></script>

    <!-- Bootstrap CSS -->
    <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <link href="{{ asset('assets/css/app.css') }}?v={{ @filemtime(public_path('assets/css/app.css')) }}" rel="stylesheet">
    <link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

    <!-- Theme Style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/dark-theme.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/semi-dark.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/header-colors.css') }}" />

    <!-- Icônes -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">

    <!-- Thème SI-RH (couleurs, cartes, formulaires) — chargé en dernier -->
    <link rel="stylesheet" href="{{ asset('assets/css/sirh.css') }}?v=2" />

    @stack('styles')

    <title>@yield('title', 'SI-RH') — YAKO AFRICA</title>
</head>

<body>
    <!--wrapper-->
    <div class="wrapper">
        <!--sidebar wrapper -->
        @include('layouts.sidebar')
        <!--end sidebar wrapper -->
        <!--start header -->
        @include('layouts.header')
        <!--end header -->

        <!--start page wrapper -->
        <div class="page-wrapper">

            @yield('content')
        </div>
        <!--end page wrapper -->

        <!--start overlay-->
        <div class="overlay toggle-icon"></div>
        <!--end overlay-->

        <!--Start Back To Top Button-->
        <a href="javascript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
        <!--End Back To Top Button-->

        <footer class="page-footer">
            <p class="mb-0">© {{ date('Y') }} YAKO AFRICA Assurances Vie — Système d'information RH</p>
        </footer>
    </div>
    <!--end wrapper-->

    {{-- Ordre des scripts : jQuery, Bootstrap, plugins, puis app.js --}}
    <script src="{{ asset('assets/js/jquery.min.js') }}"></script>

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('assets/plugins/vectormap/jquery-jvectormap-2.0.2.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/vectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('assets/plugins/chartjs/js/chart.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- index.js / index2.js (graphiques de démonstration du thème) retirés :
         ils provoquaient une erreur JavaScript sur toutes les pages. --}}
    <script src="{{ asset('assets/js/app.js') }}?v={{ @filemtime(public_path('assets/js/app.js')) }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof PerfectScrollbar !== 'undefined' && document.querySelector('.app-container')) {
                new PerfectScrollbar('.app-container');
            }
        });
    </script>

    <script src="{{ asset('assets/plugins/datatable/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/datatable/js/dataTables.bootstrap5.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            if (typeof jQuery !== 'undefined' && jQuery.fn.DataTable) {
                if (document.getElementById('example')) {
                    jQuery('#example').DataTable();
                }
                if (document.getElementById('example2')) {
                    var table = jQuery('#example2').DataTable({
                        lengthChange: false,
                        buttons: ['copy', 'excel', 'pdf', 'print'],
                        language: {
                            searchPlaceholder: 'Rechercher dans le tableau ...',
                            sSearch: '',
                            lengthMenu: '_MENU_ ',
                            sInfo: 'Affichage de _START_ à _END_ sur _TOTAL_ entrées',
                            sInfoEmpty: 'Affichage de 0 à 0 sur 0 entrées',
                            sInfoFiltered: '(filtrées de _MAX_ entrées totales)',
                            sInfoPostFix: '',
                            sLoadingRecords: 'Chargement en cours...',
                            sZeroRecords: 'Aucun enregistrement correspondant trouvé',
                            sEmptyTable: 'Aucune donnée disponible dans le tableau',
                            oPaginate: {
                                sFirst: 'Premier',
                                sPrevious: 'Précédent',
                                sNext: 'Suivant',
                                sLast: 'Dernier'
                            },
                            oAria: {
                                sSortAscending: ': activer pour trier la colonne par ordre croissant',
                                sSortDescending: ': activer pour trier la colonne par ordre décroissant'
                            }
                        }
                    });
                    table.buttons().container()
                        .appendTo('#example2_wrapper .col-md-6:eq(0)');
                }
            }
        });
    </script>

    {{-- Menu latéral : initialisation de secours si app.js ne l'a pas fait --}}
    <script>
        (function() {
            function initMetisMenu() {
                if (typeof jQuery === 'undefined' || !jQuery.fn.metisMenu) return;
                var menu = jQuery('#menu');
                if (menu.length && !menu.data('metisMenu')) {
                    menu.metisMenu();
                }
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initMetisMenu);
            } else {
                initMetisMenu();
            }
        })();
    </script>

    {{-- Menu latéral : ouverture / fermeture, indépendant de app.js --}}
    <script>
        (function() {
            var wrapper = document.querySelector('.wrapper');
            var sidebar = document.querySelector('.sidebar-wrapper');
            if (!wrapper) return;

            // Capture au niveau du document : ces clics ne passent plus par app.js
            document.addEventListener('click', function(e) {
                var cible = e.target.closest('.mobile-toggle-menu, .overlay, .sidebar-wrapper .toggle-icon');
                if (!cible) return;
                e.preventDefault();
                e.stopPropagation();
                if (cible.classList.contains('mobile-toggle-menu')) {
                    wrapper.classList.add('toggled');            // mobile : ouvre le menu
                } else if (cible.classList.contains('overlay')) {
                    wrapper.classList.remove('toggled');         // mobile : ferme le menu
                } else {
                    wrapper.classList.toggle('toggled');         // ordinateur : réduit / déplie
                    wrapper.classList.remove('sidebar-hovered');
                }
            }, true);

            // Ordinateur, menu réduit : il se déplie au survol
            if (sidebar) {
                sidebar.addEventListener('mouseenter', function() {
                    if (wrapper.classList.contains('toggled')) wrapper.classList.add('sidebar-hovered');
                });
                sidebar.addEventListener('mouseleave', function() {
                    wrapper.classList.remove('sidebar-hovered');
                });
            }
        })();
    </script>

    @stack('scripts')
</body>

</html>
