<x-layout>
    <section class="container mx-auto h-full py-6">
        <h1 class="text-3xl font-bold text-center">Register</h1>
        <div class="h-full grid items-center justify-center">
            <form action="{{ route('register') }}" class="border rounded p-4 grid gap-y-4" method="post">
                @csrf
                <div class="grid">
                    <label for="" class="font-bold">Name</label>
                    <input type="text" name="name" placeholder="name" class="border p-2 rounded">
                    @error('email')
                        <span class="text-red-400">{{ $message }}</span>
                    @enderror
                    
                </div>
                <div class="grid">
                    <label for="" class="font-bold">Email</label>
                    <input type="email" name="email" placeholder="email" class="border p-2 rounded">
                    @error('email')
                        <span class="text-red-400">{{ $message }}</span>
                    @enderror
                    
                </div>
                <div class="grid">
                    <label for=""  class="font-bold">Password</label>
                    <input type="password" name="password" placeholder="Password" class="border p-2 rounded">
                    @error('password')
                        <span class="text-red-400">{{ $message }}</span>
                    @enderror
                </div>
                <button class="bg-gray-900 text-gray-50 hover:text-orange-400 rounded py-2">register</button>
            </form>
        </div>
        
    </section>
</x-layout>