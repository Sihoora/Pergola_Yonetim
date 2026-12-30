@extends('admin.tema')

@section('master')
    <x-panel.kutu baslik="Kullanıcılar ve Roller">
        <table class="table">
            <thead>
                <tr>
                    <th>Kullanıcı Adı</th>
                    <th>E-posta</th>
                    <th>Mevcut Rol</th>
                    <th>Rol Atama</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->roles->pluck('name')->join(', ') ?: 'Onay bekliyor' }}</td>
                        <td>
                            <form action="{{ route('users.assignRole', $user) }}" method="POST" class="form-inline">
                                @csrf
                                <select name="role_id" class="form-control form-control-sm mr-2" required aria-label="Rol">
                                    <option value="">Rol Seç</option>
                                    @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected($user->roles->contains($role))>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">Kaydet</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </x-panel.kutu>
@endsection
