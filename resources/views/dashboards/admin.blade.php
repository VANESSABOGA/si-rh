@extends('layouts.main')
@section('content')
    <div class="page-content">
        <x-app-layout>
            <x-slot name="header">
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Administration') }}
                </h2>
            </x-slot>

            <style>
                .kpi-card {
                    border-radius: 12px;
                    transition: all 0.2s ease-in-out;
                }

                .kpi-card:hover {
                    transform: translateY(-3px);
                    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08) !important;
                }

                .kpi-card .card-body {
                    padding: 1.25rem;
                }

                .kpi-label {
                    font-size: 0.82rem;
                    font-weight: 600;
                    line-height: 1.4;
                    min-height: 42px;
                }

                .kpi-value {
                    margin-top: 8px;
                    font-size: 2rem;
                    font-weight: 700;
                    line-height: 1;
                }
            </style>

            <div class="py-12">
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <p class="text-gray-900 dark:text-gray-100">
                            {{ __('Bienvenue') }}, {{ Auth::user()->name }}. {{ __('Vue d\'ensemble du système SIRH.') }}
                        </p>
                    </div>

                    {{-- <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <x-kpi-card label="Agents actifs" :value="$nbAgentsActifs" color="indigo" />
                        <x-kpi-card label="Comptes utilisateurs" :value="$nbUtilisateurs" color="indigo" />
                        <x-kpi-card label="Contrats actifs" :value="$nbContratsActifs" color="green" />
                        <x-kpi-card label="Contrats expirant sous 30 jours" :value="$nbContratsExpirant" color="amber" />
                        <x-kpi-card label="Absences en attente de validation" :value="$nbAbsencesEnAttente" color="amber" />
                        <x-kpi-card label="Actualités en attente de publication" :value="$nbActualitesAValider" color="amber" />
                    </div> --}}

                    <div class="container-fluid p-0">
                        <div class="row g-4">

                            {{-- Agents actifs --}}
                            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                                <div class="card kpi-card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="kpi-label text-muted">
                                            Agents actifs
                                        </div>
                                        <div class="kpi-value text-primary">
                                            {{ $nbAgentsActifs }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Comptes utilisateurs --}}
                            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                                <div class="card kpi-card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="kpi-label text-muted">
                                            Comptes utilisateurs
                                        </div>
                                        <div class="kpi-value text-info">
                                            {{ $nbUtilisateurs }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Contrats actifs --}}
                            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                                <div class="card kpi-card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="kpi-label text-muted">
                                            Contrats actifs
                                        </div>
                                        <div class="kpi-value text-success">
                                            {{ $nbContratsActifs }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Contrats expirant --}}
                            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                                <div class="card kpi-card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="kpi-label text-muted">
                                            Expirations <small>(30 jours)</small>
                                        </div>
                                        <div class="kpi-value text-warning">
                                            {{ $nbContratsExpirant }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Absences à valider --}}
                            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                                <div class="card kpi-card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="kpi-label text-muted">
                                            Absences à valider
                                        </div>
                                        <div class="kpi-value text-warning">
                                            {{ $nbAbsencesEnAttente }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Actualités à publier --}}
                            <div class="col-12 col-sm-6 col-md-4 col-xl-2">
                                <div class="card kpi-card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <div class="kpi-label text-muted">
                                            Actualités à publier
                                        </div>
                                        <div class="kpi-value text-danger">
                                            {{ $nbActualitesAValider }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                            {{ __('Accès rapides') }}
                        </h3>
                        <div class="flex flex-wrap gap-3">
                            <a href="{{ route('profile.edit') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white">
                                {{ __('Mon profil') }}
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </x-app-layout>
    </div>
