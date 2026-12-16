{{--
    Cloche des notifications applicatives (header principal + header onboarding).
    Variables optionnelles : $boutonClasse (classes du bouton).
--}}
@auth
    @php
        $limiteCloche  = config('sirh.notifications.limite_cloche', 8);
        $nbNonLues     = auth()->user()->unreadNotifications()->count();
        $dernieresNotifs = auth()->user()->notifications()->latest()->limit($limiteCloche)->get();
    @endphp

    <li class="nav-item dropdown dropdown-large" id="sirh-cloche">
        <div class="dropdown">
            <button class="{{ $boutonClasse ?? 'btn btn-light' }} position-relative" type="button"
                    data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <i class="bx bx-bell fs-4"></i>
                <span id="sirh-cloche-badge"
                      class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger {{ $nbNonLues ? '' : 'd-none' }}">
                    {{ $nbNonLues > 99 ? '99+' : $nbNonLues }}
                </span>
            </button>

            <div class="dropdown-menu dropdown-menu-end shadow p-0" style="width: 380px; max-width: 95vw;">
                <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                    <h6 class="mb-0">Notifications</h6>
                    @if ($nbNonLues > 0)
                        <form method="POST" action="{{ route('notifications.tout-lire') }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-link btn-sm p-0 text-decoration-none">
                                Tout marquer comme lu ({{ $nbNonLues }})
                            </button>
                        </form>
                    @endif
                </div>

                <div style="max-height: 400px; overflow-y: auto;">
                    @forelse ($dernieresNotifs as $notif)
                        @php
                            $couleurNotif = $notif->data['color'] ?? 'primary';
                            $iconeNotif   = $notif->data['icon'] ?? 'bx-bell';
                        @endphp
                        <a href="{{ route('notifications.lire', $notif->id) }}"
                           class="dropdown-item p-3 border-bottom text-wrap {{ is_null($notif->read_at) ? 'bg-light' : '' }}">
                            <div class="d-flex gap-3">
                                <div><i class="bx {{ $iconeNotif }} fs-4 text-{{ $couleurNotif }}"></i></div>
                                <div class="flex-grow-1" style="min-width: 0;">
                                    <div class="fw-semibold {{ is_null($notif->read_at) ? '' : 'text-muted' }}">
                                        {{ $notif->data['title'] ?? 'Notification' }}
                                    </div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($notif->data['message'] ?? '', 110) }}</div>
                                    <small class="text-secondary">{{ $notif->created_at->diffForHumans() }}</small>
                                </div>
                                @if (is_null($notif->read_at))
                                    <span class="mt-1 rounded-circle bg-primary flex-shrink-0" style="width:8px;height:8px;"></span>
                                @endif
                            </div>
                        </a>
                    @empty
                        <div class="text-center p-4">
                            <i class="bx bx-bell-off fs-1 text-muted"></i>
                            <p class="text-muted mb-0 mt-2">Aucune notification</p>
                        </div>
                    @endforelse
                </div>

                <div class="text-center p-2 border-top">
                    <a href="{{ route('notifications.index') }}" class="small text-decoration-none">
                        Voir toutes les notifications
                    </a>
                </div>

                {{-- Notifications push sur cet appareil (affiché si les clés VAPID sont configurées) --}}
                @if (config('sirh.webpush.actif') && config('sirh.webpush.public_key'))
                    <div id="sirh-push" class="d-none border-top px-3 py-2 bg-light" style="font-size: .8rem;">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2" style="min-width: 0;">
                                <i class="bx bx-mobile-alt fs-5 text-secondary"></i>
                                <div style="min-width: 0;">
                                    <div class="fw-semibold">Notifications sur cet appareil</div>
                                    <div id="sirh-push-etat" class="text-muted"></div>
                                </div>
                            </div>
                            <div class="d-flex gap-1 flex-shrink-0">
                                <button type="button" id="sirh-push-test" class="btn btn-sm btn-outline-secondary d-none">Tester</button>
                                <button type="button" id="sirh-push-bouton" class="btn btn-sm btn-success d-none"></button>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </li>

    @once
        <script>
            // Rafraîchit le compteur de la cloche toutes les 60 s (sans recharger la page).
            (function () {
                const badge = document.getElementById('sirh-cloche-badge');
                if (!badge || !window.fetch) return;

                setInterval(function () {
                    fetch(@json(route('notifications.resume')), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin'
                    })
                        .then(function (r) { return r.ok ? r.json() : null; })
                        .then(function (data) {
                            if (!data) return;
                            badge.textContent = data.non_lues > 99 ? '99+' : data.non_lues;
                            badge.classList.toggle('d-none', data.non_lues === 0);
                        })
                        .catch(function () {});
                }, 60000);
            })();

            // Notifications push : abonnement de l'appareil (service worker public/sw.js).
            (function () {
                const bloc = document.getElementById('sirh-push');
                if (!bloc) return;

                const etat   = document.getElementById('sirh-push-etat');
                const bouton = document.getElementById('sirh-push-bouton');
                const test   = document.getElementById('sirh-push-test');
                const csrf   = document.querySelector('meta[name="csrf-token"]')?.content || @json(csrf_token());
                const cle    = @json(config('sirh.webpush.public_key'));
                const urls   = {
                    abonner: @json(route('notifications.push.abonner')),
                    desabonner: @json(route('notifications.push.desabonner')),
                    test: @json(route('notifications.push.test')),
                    sw: @json(asset('sw.js')),
                };

                const afficher = (texte, libelleBouton = null, classe = 'btn-success') => {
                    bloc.classList.remove('d-none');
                    etat.textContent = texte;
                    bouton.classList.toggle('d-none', !libelleBouton);
                    if (libelleBouton) {
                        bouton.textContent = libelleBouton;
                        bouton.className = 'btn btn-sm ' + classe;
                    }
                };

                if (!('serviceWorker' in navigator) || !('PushManager' in window) || !('Notification' in window)) {
                    afficher('Non prises en charge par ce navigateur.');
                    return;
                }
                if (!window.isSecureContext) {
                    afficher('Indisponibles : le SI-RH doit être ouvert en https://');
                    return;
                }

                const enBinaire = (base64) => {
                    const brut = atob((base64 + '='.repeat((4 - base64.length % 4) % 4)).replace(/-/g, '+').replace(/_/g, '/'));
                    return Uint8Array.from(brut, (c) => c.charCodeAt(0));
                };

                const envoyer = (url, methode, corps) => fetch(url, {
                    method: methode,
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                    body: JSON.stringify(corps || {}),
                });

                let enregistrement = null;

                const rafraichir = async () => {
                    const abonnement = await enregistrement.pushManager.getSubscription();
                    test.classList.toggle('d-none', !abonnement);

                    if (Notification.permission === 'denied') {
                        afficher('Bloquées dans les réglages du navigateur pour ce site.');
                    } else if (abonnement) {
                        afficher('Activées : vous êtes prévenu(e) des nouvelles actualités.', 'Désactiver', 'btn-outline-secondary');
                    } else {
                        afficher('Soyez prévenu(e) des nouvelles actualités, même SI-RH fermé.', 'Activer', 'btn-success');
                    }
                    return abonnement;
                };

                navigator.serviceWorker.register(urls.sw).then(async (reg) => {
                    enregistrement = reg;
                    const abonnement = await rafraichir();

                    // Resynchronise l'abonnement de cet appareil avec le compte connecté (une fois par jour)
                    if (abonnement) {
                        const marque = 'sirh-push-sync';
                        const valeur = abonnement.endpoint + '|' + @json(auth()->id()) + '|' + new Date().toDateString();
                        try {
                            if (localStorage.getItem(marque) !== valeur) {
                                await envoyer(urls.abonner, 'POST', abonnement.toJSON());
                                localStorage.setItem(marque, valeur);
                            }
                        } catch (e) {}
                    }
                }).catch(() => afficher("Service de notifications indisponible."));

                // Les clics à l'intérieur du menu ne doivent pas le refermer
                bloc.addEventListener('click', (e) => e.stopPropagation());

                bouton.addEventListener('click', async () => {
                    if (!enregistrement) return;
                    bouton.disabled = true;
                    try {
                        const existant = await enregistrement.pushManager.getSubscription();
                        if (existant) {
                            await envoyer(urls.desabonner, 'DELETE', { endpoint: existant.endpoint });
                            await existant.unsubscribe();
                        } else {
                            const permission = await Notification.requestPermission();
                            if (permission === 'granted') {
                                const abonnement = await enregistrement.pushManager.subscribe({
                                    userVisibleOnly: true,
                                    applicationServerKey: enBinaire(cle),
                                });
                                const reponse = await envoyer(urls.abonner, 'POST', abonnement.toJSON());
                                if (!reponse.ok) throw new Error('enregistrement');
                            }
                        }
                    } catch (e) {
                        etat.textContent = "L'activation a échoué. Réessayez ou contactez l'administrateur.";
                        bouton.disabled = false;
                        return;
                    }
                    bouton.disabled = false;
                    await rafraichir();
                });

                test.addEventListener('click', async () => {
                    test.disabled = true;
                    const reponse = await envoyer(urls.test, 'POST').catch(() => null);
                    etat.textContent = reponse && reponse.ok
                        ? 'Notification de test envoyée.'
                        : "Le serveur n'a pas pu joindre le service de notifications (accès internet du serveur ?).";
                    test.disabled = false;
                });
            })();
        </script>
    @endonce
@endauth
