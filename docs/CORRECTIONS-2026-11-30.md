# SI-RH — Corrections et nouveau design (30/11/2026)

## Sécurité (accès)

| Problème | Correction |
|---|---|
| `GET /test/donne_role` permettait à n'importe quel utilisateur connecté de se donner n'importe quel rôle | Route supprimée ; attribution d'un rôle en `POST /admins/agents/roles`, RH/admin uniquement |
| Liste des agents, nouvel agent, carrières, paramétrage (`/agents`, `/nouvel-agent`, `/admins/*`, `/parametres/*`) ouverts à tout connecté | Réservés aux rôles `rh` et `admin` |
| Actions de traitement des demandes RH (valider, rejeter, clôturer…) ouvertes à tout connecté | Réservées RH/admin ; commentaire limité à l'auteur et aux RH |
| `/mes-demandes-rh/liste-demandes` montrait les demandes de tout le personnel | Réservé RH/admin |
| Validation N+1 : contrôles `authorize()` commentés (n'importe qui pouvait valider) | Rétablis via `DemandeCongePolicy` (`voirCommeN1`, `validerN1`, `rejeterN1`) |
| Fiche d'un agent (`/agents/{id}`) visible par tous | RH, l'agent lui-même ou son N+1 |
| Photo de profil d'un agent modifiable par n'importe qui | Propriétaire ou RH ; un seul nom de fichier (`IMG_<matricule>.JPG`) |
| Pièces jointes des demandes RH : plantage si l'identifiant n'existe pas | Erreur 404 propre ; accès auteur ou RH |
| Dénonciations visibles par le N+1 du déclarant | Visibles par le déclarant et la conformité uniquement |
| Inscription Breeze (`POST /register`) et suppression de compte encore actives | Désactivées |
| Changement d'email depuis « Mon profil » (identifiant de connexion) | Email en lecture seule |
| Back-office conformité inaccessible au rôle `conformite` | Ouvert aux rôles `rh`, `admin` et `conformite` |

## Pages qui plantaient ou ne s'affichaient pas

- « Congés à valider » : erreur 404 (route captée par `conges/{demande}`).
- « Paramétrage → Modules » : classe `Modules` inexistante.
- « Mon équipe → liste » (variable non définie) et « Organigramme → Ma direction » (vue incomplète).
- Coffre-fort : méthodes et routes inexistantes (`showDocument`, `printAllDocuments`, coffre admin).
- Accusés PDF côté conformité : méthodes inexistantes.
- `/admins/agents` (variables manquantes) et `/admins/agents/{id}/edit` (vue inexistante).
- Tableau de bord admin : il reposait sur un composant Breeze qui cassait la mise en page ; les comptes admin ont maintenant le tableau de bord RH.
- « Demandes RH à traiter » affichait la liste personnelle de l'agent connecté (0 demande).
- Menu Paramétrage → Directions, Départements, Services, Postes : ouvrait du JSON brut ; ouvre maintenant le bon onglet.
- En-tête : plantage si le compte n'a pas d'agent ; le nom de l'agent pouvait être remplacé par « ADMIN RH » dans toute la page.

## Fonctionnalités corrigées

- Tableau de bord RH : statuts de congé erronés (`en_attente`, `valide`… n'existent pas), donc compteurs et listes à 0 ; jours calculés avec `nb_jours`.
- Équipe d'un N+1 : identifiants d'affectation pris pour des identifiants d'agent.
- Les scripts et styles des pages (`@push`) n'étaient jamais affichés, d'où des tableaux et graphiques vides. La mise en page a maintenant `@stack('styles')` et `@stack('scripts')`, et les blocs placés hors section ont été rangés (sans second chargement de jQuery).
- `index.js` et `index2.js` (graphiques de démonstration du thème) provoquaient une erreur JavaScript sur toutes les pages : retirés.
- Réaffectation d'une demande RH : la liste des gestionnaires était vide.
- Objet des demandes RH affiché « d&#039;adresse » (double échappement).
- Ancienneté affichée « 5 ans 13 heures avant ».
- Menu « Validation / Mon équipe » visible aussi pour un responsable qui a des collaborateurs sans avoir le rôle `n1`.
- Rôle `n+1` (inexistant) remplacé par `n1`.
- Habilitation d'un agent : le rôle n'était pas réellement attribué.
- Page « Mon compte » refaite en français.
- Requête « délai dépassé » des demandes RH compatible MySQL et SQLite.
- Migration `2026_10_20_100000_aligner_schema_existant` : colonnes utilisées par le code mais créées par aucune migration (sans effet sur la base actuelle).

## Design

- Feuille de style commune `public/assets/css/sirh.css` (couleurs, cartes, formulaires, menu, bandeaux).
- Tous les dégradés remplacés par des couleurs pleines.
- Retirés : effets de verre (`backdrop-filter`), « soulèvement » des cartes au survol, grandes ombres colorées, cercles décoratifs des bandeaux, emojis (interface, commentaires, journaux JavaScript), formules d'accroche génériques.

## Nettoyage

Fichiers morts supprimés : copies (`* copy.php`, `*20102026*`, `webSAVE…`), `welcome3`, anciennes vues, et les fichiers vides créés par erreur à la racine (`count()`, `exists()`, `toArray()`…).

## À faire

```bash
php artisan migrate
php artisan optimize:clear
```
