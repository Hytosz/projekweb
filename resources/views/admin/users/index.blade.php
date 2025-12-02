@extends('layouts.master')

@section('title','Manajemen Users')

@section('content')
  <h1 class="text-2xl font-semibold mb-4">Manajemen Users</h1>

  <table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-100">
      <tr>
        <th class="p-2">#</th>
        <th class="p-2">Name</th>
        <th class="p-2">Email</th>
        <th class="p-2">Role</th>
        <th class="p-2">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($users as $u)
      <tr class="border-t">
        <td class="p-2">{{ $u->id }}</td>
        <td class="p-2">{{ $u->name }}</td>
        <td class="p-2">{{ $u->email }}</td>
        <td class="p-2">{{ $u->role }}</td>
        <td class="p-2">
          <form action="{{ route('admin.users.updateRole', $u) }}" method="POST" class="flex gap-2 items-center">
            @csrf
            <select name="role" class="border p-1">
              <option value="user" @selected($u->role=='user')>User</option>
              <option value="admin" @selected($u->role=='admin')>Admin</option>
            </select>
            <button class="bg-blue-600 text-white px-3 py-1 rounded">Update</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <div class="mt-4">
    {{ $users->links() }}
  </div>
@endsection
