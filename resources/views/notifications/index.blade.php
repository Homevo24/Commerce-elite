@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- En-tête --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-3 flex-wrap">
            <h2 class="text-2xl font-bold text-gray-800">Notifications</h2>
            @if($unread->count() > 0)
                <span class="bg-[#780000] text-white text-xs font-bold px-2.5 py-1 rounded-full">
                    {{ $unread->count() }} non lue{{ $unread->count() > 1 ? 's' : '' }}
                </span>
            @endif
        </div>
        <div class="flex items-stretch sm:items-center gap-2 flex-col sm:flex-row w-full sm:w-auto">
            @if($unread->count() > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit"
                            class="flex items-center justify-center gap-1.5 px-4 py-2 text-sm font-medium text-white rounded-lg transition-colors w-full sm:w-auto"
                            style="background-color:#001233">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                        </svg>
                        Tout marquer comme lu
                    </button>
                </form>
            @endif
            @if($read->count() > 0)
                <form method="POST" action="{{ route('notifications.destroy-all') }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="flex items-center justify-center gap-1.5 px-4 py-2 text-sm font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-red-50 hover:text-red-600 hover:border-red-200 transition-colors w-full sm:w-auto">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Supprimer les lues
                    </button>
                </form>
            @endif
        </div>
    </div>

    {{-- Section non lues --}}
    @if($unread->count() > 0)
    <div>
        <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wide mb-3">
            Non lues ({{ $unread->count() }})
        </h3>
        <div class="space-y-2">
            @foreach($unread as $notification)
            <div class="flex flex-wrap sm:flex-row sm:flex-nowrap sm:items-start gap-4 p-4 rounded-xl border-2 border-blue-100 bg-blue-50">
                {{-- Icône selon le type --}}
                <div class="flex-shrink-0 mt-0.5">
                    @php $type = $notification->data['type'] ?? ''; @endphp
                    @if(in_array($type, ['low_stock', 'out_of_stock']))
                        <div class="w-10 h-10 rounded-full flex items-center justify-center
                                    {{ $type === 'out_of_stock' ? 'bg-red-100' : 'bg-orange-100' }}">
                            <svg class="w-5 h-5 {{ $type === 'out_of_stock' ? 'text-red-600' : 'text-orange-500' }}"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                    @elseif($type === 'savings_objective')
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                    @elseif($type === 'reserve_credited')
                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    @else
                        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.35 2.7A1 1 0 007 17h10M17 21a2 2 0 100-4 2 2 0 000 4zm-10 0a2 2 0 100-4 2 2 0 000 4z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- Contenu --}}
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-gray-800 leading-snug">
                        {{ $notification->data['message'] ?? '' }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        {{ $notification->created_at->diffForHumans() }}
                    </p>
                </div>

                {{-- Actions --}}
                <div class="w-full sm:w-auto flex items-center gap-2 flex-shrink-0 justify-center sm:justify-start">
                    @if(!empty($notification->data['url']))
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                            @csrf
                            <input type="hidden" name="redirect_to" value="{{ $notification->data['url'] }}">
                            <button type="submit"
                                    class="px-3 py-1.5 text-xs font-medium text-white rounded-lg transition-colors"
                                    style="background-color:#001233">
                                Voir
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                        @csrf
                        <button type="submit"
                                class="px-3 py-1.5 text-xs font-medium text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-[#e9ecef] transition-colors">
                            Marquer lu
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Section lues --}}
    @if($read->count() > 0)
    <div>
        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-3">
            Lues
        </h3>
        <div class="space-y-2">
            @foreach($read as $notification)
            <div class="flex flex-wrap sm:flex-row sm:flex-nowrap sm:items-start gap-4 p-4 rounded-xl border border-gray-100 bg-white">
                {{-- Icône selon le type --}}
                <div class="flex-shrink-0 mt-0.5">
                    @php $type = $notification->data['type'] ?? ''; @endphp
                    @if(in_array($type, ['low_stock', 'out_of_stock']))
                        <div class="w-9 h-9 rounded-full bg-[#e9ecef] flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                    @elseif($type === 'savings_objective')
                        <div class="w-9 h-9 rounded-full bg-[#e9ecef] flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                    @elseif($type === 'reserve_credited')
                        <div class="w-9 h-9 rounded-full bg-[#e9ecef] flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    @else
                        <div class="w-9 h-9 rounded-full bg-[#e9ecef] flex items-center justify-center">
                            <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-1.35 2.7A1 1 0 007 17h10M17 21a2 2 0 100-4 2 2 0 000 4zm-10 0a2 2 0 100-4 2 2 0 000 4z"/>
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- Contenu --}}
                <div class="flex-1 min-w-0">
                    <p class="text-sm text-gray-500 leading-snug">
                        {{ $notification->data['message'] ?? '' }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        {{ $notification->created_at->diffForHumans() }}
                    </p>
                </div>

                {{-- Action supprimer --}}
                <div class="w-full sm:w-auto flex-shrink-0 justify-center sm:justify-start">
                    <form method="POST" action="{{ route('notifications.destroy', $notification->id) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="px-3 py-1.5 text-xs font-medium text-gray-400 hover:text-red-600 hover:bg-red-50 border border-gray-100 rounded-lg transition-colors">
                            Supprimer
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $read->links() }}
        </div>
    </div>
    @endif

    {{-- État vide --}}
    @if($unread->count() === 0 && $read->count() === 0)
    <div class="flex flex-col items-center justify-center py-24 text-center">
        <div class="w-16 h-16 rounded-full bg-[#e9ecef] flex items-center justify-center mb-4">
            <svg class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
        </div>
        <p class="text-lg font-medium text-gray-600">Aucune notification pour le moment.</p>
        <p class="text-sm text-gray-400 mt-1">Vos alertes stock, ventes et épargne apparaîtront ici.</p>
    </div>
    @endif

</div>
@endsection
