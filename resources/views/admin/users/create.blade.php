<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-10">

    <div class="max-w-lg mx-auto bg-white p-10 rounded-3xl shadow-2xl">
        <h2 class="text-2xl font-bold mb-6 text-center text-gray-800 uppercase">Tambah Pengguna Baru</h2>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block font-bold mb-2">Nama</label>
                <input type="text" name="name" class="w-full border p-3 rounded-xl bg-gray-50" required>
            </div>

            <div class="mb-4">
                <label class="block font-bold mb-2">Email</label>
                <input type="email" name="email" class="w-full border p-3 rounded-xl bg-gray-50" required>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block font-bold mb-2">Password</label>
                    <input type="password" name="password" class="w-full border p-3 rounded-xl bg-gray-50" required>
                </div>
                <div>
                    <label class="block font-bold mb-2">Role</label>
                    <select name="role" class="w-full border p-3 rounded-xl bg-gray-50">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>

            <div class="mt-8">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-2xl shadow-xl transition-all active:scale-95 block text-center"
                    style="cursor: pointer; position: relative; z-index: 50;">
                    SIMPAN DATA USER
                </button>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('admin.users') }}" class="text-gray-400 font-bold hover:underline">Batal</a>
            </div>
        </form>
    </div>

</body>
</html>
