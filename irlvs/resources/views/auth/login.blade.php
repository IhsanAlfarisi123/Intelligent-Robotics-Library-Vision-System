<x-guest-layout>

<div class="min-h-screen flex items-center justify-center relative overflow-hidden bg-[#020617] text-cyan-300">

    <!--  GRID BACKGROUND -->
    <div class="absolute inset-0 bg-[linear-gradient(rgba(0,255,255,0.05)_1px,transparent_1px),linear-gradient(90deg,rgba(0,255,255,0.05)_1px,transparent_1px)] bg-[size:40px_40px]"></div>

    <!--  SCAN LINE -->
    <div class="absolute inset-0 pointer-events-none animate-pulse opacity-10 
        bg-[linear-gradient(transparent_95%,rgba(0,255,255,0.3)_100%)] bg-[size:100%_4px]">
    </div>

    <!--  GLOW ORBS -->
    <div class="absolute w-96 h-96 bg-cyan-500/20 blur-3xl top-[-100px] left-[-100px]"></div>
    <div class="absolute w-96 h-96 bg-blue-500/20 blur-3xl bottom-[-100px] right-[-100px]"></div>

    <!--  PANEL BORDER -->
    <div class="relative w-full max-w-md border border-cyan-400/30 rounded-2xl shadow-[0_0_40px_rgba(0,255,255,0.2)]">

        <!-- PANEL -->
        <div class="bg-black/60 backdrop-blur-xl p-8 rounded-2xl">

           <!-- HEADER -->
<div class="text-center mb-8">

    <!-- LOGO POLMAN -->
   <img src="{{ Vite::asset('resources/images/polman-bandung.png') }}" 
     class="w-28 md:w-32 mx-auto mb-5 drop-shadow-[0_0_15px_rgba(6,182,212,0.6)]">

    <div class="text-3xl mb-1"></div>

    <h2 class="text-xl tracking-widest text-cyan-400 font-semibold">
    INTELLIGENT ROBOTIC
</h2>

<h3 class="text-lg tracking-widest text-cyan-300">
    LIBRARY VISION SYSTEM
</h3>

    <p class="text-xs text-cyan-600">
        POLMAN BANDUNG • AUTHORIZED ACCESS
    </p>
</div>
            <!-- STATUS -->
            <x-auth-session-status class="mb-4 text-center text-green-400 text-sm" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-6" id="loginForm">
                @csrf

                <!-- EMAIL -->
                <div>
                    <label class="text-xs text-cyan-500 tracking-wider">USER ID</label>
                    <input 
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required autofocus
                        class="w-full mt-1 px-3 py-2 bg-black/40 border border-cyan-400/20 rounded-lg text-cyan-300 focus:outline-none focus:ring-1 focus:ring-cyan-400 placeholder-cyan-700"
                        placeholder="input@system.id">

                    <x-input-error :messages="$errors->get('email')" class="mt-1 text-red-400 text-xs" />
                </div>

                <!-- PASSWORD -->
                <div>
                    <label class="text-xs text-cyan-500 tracking-wider">ACCESS KEY</label>
                    <div class="relative">
                        <input 
                            id="password"
                            type="password"
                            name="password"
                            required
                            class="w-full mt-1 px-3 py-2 bg-black/40 border border-cyan-400/20 rounded-lg text-cyan-300 focus:outline-none focus:ring-1 focus:ring-cyan-400 placeholder-cyan-700"
                            placeholder="••••••••">

                        <button type="button" onclick="togglePassword()" 
                            class="absolute right-2 top-2 text-cyan-500 hover:text-cyan-300 text-sm">
                            SHOW
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-1 text-red-400 text-xs" />
                </div>

                <!-- OPTIONS -->
                <div class="flex items-center justify-between text-xs text-cyan-500">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="mr-2">
                        REMEMBER
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="hover:text-cyan-300">
                            RESET ACCESS
                        </a>
                    @endif
                </div>

                <!-- BUTTON -->
                <button 
                    id="loginBtn"
                    type="submit"
                    class="w-full py-2 text-black bg-cyan-400 hover:bg-cyan-300 font-semibold rounded-lg tracking-widest transition active:scale-95">

                    <span id="btnText">INITIATE</span>
                </button>

            </form>

            <!-- FOOTER -->
            <div class="mt-6 text-center text-[10px] text-cyan-700">
                SYSTEM v1.0 • IRLVS CORE
            </div>

        </div>
    </div>

</div>

<!-- SCRIPT -->
<script>
function togglePassword() {
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}

document.getElementById("loginForm").addEventListener("submit", function() {
    document.getElementById("btnText").innerText = "PROCESSING...";
});
</script>

</x-guest-layout>