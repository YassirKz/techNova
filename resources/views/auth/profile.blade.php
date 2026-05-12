@extends('layouts.blog')

@section('main')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Mon Profil</h4>
                    <a href="{{ route('logout') }}" class="btn btn-sm btn-danger"
                       onclick="event.preventDefault(); document.getElementById('logout-form-profile').submit();">
                        Déconnexion
                    </a>
                    <form id="logout-form-profile" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </div>
                <div class="card-body text-center">
                    <div class="mb-4">
                        <img src="{{ $user->avatar ? (Str::startsWith($user->avatar, 'http') ? $user->avatar : asset('storage/' . $user->avatar)) : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random' }}" 
                             alt="Avatar" class="rounded-circle shadow" style="width: 150px; height: 150px; object-fit: cover;">
                    </div>
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3 text-start">
                            <label for="avatar" class="form-label">Changer l'avatar</label>
                            <input type="file" class="form-control" id="avatar" name="avatar">
                        </div>
                        <div class="mb-3 text-start">
                            <label for="name" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="mb-3 text-start">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Mettre à jour le profil</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
