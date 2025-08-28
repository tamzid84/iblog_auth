@extends('layouts.master')

@section('content')
<div class="mb-6">
  <h1 class="text-2xl font-bold">User Management</h1>
  <p class="text-gray-600">Promote creators, assign admins, disable accounts.</p>
</div>

@if(session('success'))
  <div class="p-3 bg-green-100 text-green-800 rounded mb-4">{{ session('success') }}</div>
@endif
@if(session('error'))
  <div class="p-3 bg-red-100 text-red-800 rounded mb-4">{{ session('error') }}</div>
@endif

<div class="overflow-x-auto bg-white shadow rounded-lg">
  <table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
      <tr>
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Active</th>
        <th class="px-4 py-2"></th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
      @foreach($users as $user)
      <tr>
        <td class="px-4 py-2">{{ $user->name }}</td>
        <td class="px-4 py-2">{{ $user->email }}</td>
        <td class="px-4 py-2">
          <form method="POST" action="{{ route('admin.users.update', $user) }}" class="flex items-center gap-2">
            @csrf @method('PUT')
            <select name="role" class="border rounded px-2 py-1">
              @foreach(['admin'=>'Admin','creator'=>'Creator','user'=>'User'] as $val => $label)
                <option value="{{ $val }}" @selected($user->role === $val)>{{ $label }}</option>
              @endforeach
            </select>
        </td>
        <td class="px-4 py-2">
            <select name="is_active" class="border rounded px-2 py-1">
              <option value="1" @selected($user->is_active)>Active</option>
              <option value="0" @selected(!$user->is_active)>Disabled</option>
            </select>
        </td>
        <td class="px-4 py-2 text-right">
            <button class="px-3 py-1 bg-blue-600 text-white rounded">Save</button>
          </form>
          <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline">
            @csrf @method('DELETE')
            <button class="ml-2 px-3 py-1 bg-red-600 text-white rounded" onclick="return confirm('Delete this user?')">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-4">
  {{ $users->links() }}
</div>
@endsection
