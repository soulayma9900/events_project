@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Event Header Image -->
        <div class="h-96 bg-gradient-to-br from-purple-400 to-purple-600 relative">
            @if($event->image)
                <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
            <div class="absolute bottom-8 left-8 right-8">
                <div class="flex items-center space-x-3 mb-4">
                    <span class="px-4 py-2 bg-white text-purple-600 rounded-full text-sm font-semibold">
                        {{ $event->category->name }}
                    </span>
                    @if($event->is_free)
                        <span class="px-4 py-2 bg-green-500 text-white rounded-full text-sm font-semibold">
                            Gratuit
                        </span>
                    @endif
                </div>
                <h1 class="text-4xl font-bold text-white mb-2">{{ $event->title }}</h1>
                <p class="text-white/90">Organisé par {{ $event->creator->name }}</p>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Description</h2>
                    <div class="prose max-w-none text-gray-600">
                        {{ $event->description }}
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="space-y-6">
                    <!-- Event Details Card -->
                    <div class="bg-gray-50 rounded-xl p-6 space-y-4">
                        <h3 class="font-bold text-gray-900 mb-4">Informations</h3>
                        
                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-purple-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <div>
                                <p class="text-sm text-gray-500">Date de début</p>
                                <p class="font-semibold text-gray-900">{{ $event->start_date->format('d/m/Y à H:i') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-purple-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <div>
                                <p class="text-sm text-gray-500">Date de fin</p>
                                <p class="font-semibold text-gray-900">{{ $event->end_date->format('d/m/Y à H:i') }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-purple-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <div>
                                <p class="text-sm text-gray-500">Lieu</p>
                                <p class="font-semibold text-gray-900">{{ $event->place }}</p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <svg class="w-5 h-5 text-purple-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <div>
                                <p class="text-sm text-gray-500">Places disponibles</p>
                                <p class="font-semibold text-gray-900">{{ $event->availablePlaces() }} / {{ $event->capacity }}</p>
                            </div>
                        </div>

                        <div class="pt-4 border-t">
                            @if($event->is_free)
                                <p class="text-3xl font-bold text-green-600">Gratuit</p>
                            @else
                                <p class="text-sm text-gray-500">Prix</p>
                                <p class="text-3xl font-bold text-purple-600">{{ number_format($event->price, 2) }} €</p>
                            @endif
                        </div>
                    </div>

                    <!-- Registration Action -->
                    @auth
                        @if(!auth()->user()->isAdmin())
                            @if($event->isUserRegistered(auth()->id()))
                                <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                                    <p class="text-green-800 font-semibold mb-4">✓ Vous êtes inscrit à cet événement</p>
                                    <form action="{{ route('events.unregister', $event) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-full bg-red-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-red-700 transition">
                                            Se désinscrire
                                        </button>
                                    </form>
                                </div>
                            @elseif($event->isFull())
                                <div class="bg-red-50 border border-red-200 rounded-xl p-6 text-center">
                                    <p class="text-red-800 font-semibold">Événement complet</p>
                                </div>
                            @else
                                <form action="{{ route('events.register', $event) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full btn-primary text-white px-6 py-3 rounded-lg font-medium hover:shadow-lg transition">
                                        S'inscrire à l'événement
                                    </button>
                                </form>
                            @endif
                        @endif
                    @else
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-6 text-center">
                            <p class="text-gray-600 mb-4">Connectez-vous pour vous inscrire</p>
                            <a href="{{ route('login') }}" class="inline-block btn-primary text-white px-6 py-2 rounded-lg font-medium hover:shadow-lg transition">
                                Se connecter
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <div class="mt-8">
        <a href="{{ route('events.index') }}" class="inline-flex items-center text-purple-600 hover:text-purple-700 font-medium">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Retour aux événements
        </a>
    </div>
</div>
@endsection