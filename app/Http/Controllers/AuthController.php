<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Laravel\Socialite\Facades\Socialite;
use App\Models\CuentaSocial;
use App\Models\Usuario;

class AuthController extends Controller
{
    // Mostrar formulario de Login
    public function showLoginForm()
    {
        return view('login');
    }

    // Procesar Login
    public function login(Request $request)
    {
        $request->validate([
            'correo' => ['required', 'email'],
            'contrasena' => ['required'],
        ]);

        $credenciales = [
            'correo' => $request->correo,
            'password' => $request->contrasena,
        ];

        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('msg', '¡Bienvenido de nuevo!');
        }

        return back()->withErrors([
            'correo' => 'Las credenciales proporcionadas no coinciden con nuestros registros.',
        ])->onlyInput('correo');
    }

    // Mostrar formulario de Registro
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Procesar Registro
    public function register(Request $request)
    {
        $request->validate([
            'nombre' => ['required', 'string', 'max:255'],
            'apellidos' => ['required', 'string', 'max:255'],
            'correo' => ['required', 'string', 'email', 'max:255', 'unique:usuarios'],
            'contrasena' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            'edad' => ['required', 'numeric', 'min:10', 'max:100'],
            'altura' => ['required', 'numeric', 'min:50', 'max:250'],
            'peso' => ['required', 'numeric', 'min:20', 'max:300'],
            'genero' => ['required', 'string', 'in:Hombre,Mujer'],
            'nivel_actividad' => ['required', 'string', 'in:Sedentario,Ligero,Moderado,Intenso,Muy Intenso'],
            'acepta_terminos' => ['accepted'],
        ], [
            'correo.unique' => 'Este correo electrónico ya está registrado.',
            'contrasena.confirmed' => 'Las contraseñas no coinciden.',
            'acepta_terminos.accepted' => 'Debes aceptar la Política de Privacidad y los Términos y Condiciones para registrarte.',
        ]);

        $usuario = Usuario::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->contrasena),
            'terminos_aceptados_en' => now(),
        ]);

        // Perfil ya relleno con los datos capturados en el registro (antes se creaba vacio)
        \App\Models\PerfilUsuario::create([
            'usuario_id' => $usuario->id,
            'apellidos' => $request->apellidos,
            'edad' => $request->edad,
            'altura' => $request->altura,
            'genero' => $request->genero,
            'nivel_actividad' => $request->nivel_actividad,
        ]);
        \App\Models\Racha::create(['usuario_id' => $usuario->id]);

        // Primera metrica de peso, igual que hace PerfilController::update() al recibir un peso nuevo
        \App\Models\Metrica::create([
            'usuario_id' => $usuario->id,
            'peso' => $request->peso,
            'altura' => $request->altura,
            'fecha_registro' => now()->toDateString(),
        ]);

        // Auto-login después de registrarse
        Auth::login($usuario);

        return redirect('/')->with('msg', '¡Cuenta creada con éxito! Bienvenido.');
    }

    // Redirige al proveedor externo (Google, y en el futuro Facebook/Apple)
    public function redirectToProvider(string $provider)
    {
        if (! config("services.{$provider}.client_id")) {
            return back()->withErrors(['correo' => ucfirst($provider).' no está disponible todavía.']);
        }

        return Socialite::driver($provider)->redirect();
    }

    // Callback tras autenticarse en el proveedor externo
    public function handleProviderCallback(string $provider)
    {
        if (! config("services.{$provider}.client_id")) {
            return redirect('/login')->withErrors(['correo' => ucfirst($provider).' no está disponible todavía.']);
        }

        try {
            $perfilExterno = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            return redirect('/login')->withErrors(['correo' => 'No se pudo completar el inicio de sesión con '.ucfirst($provider).'.']);
        }

        // 1. Cuenta social ya enlazada anteriormente -> login directo
        $cuentaSocial = CuentaSocial::where('proveedor', $provider)
            ->where('proveedor_id', $perfilExterno->getId())
            ->first();

        if ($cuentaSocial) {
            Auth::login($cuentaSocial->usuario);
            return redirect('/')->with('msg', '¡Bienvenido de nuevo!');
        }

        // 2. Ya existe una cuenta manual con ese correo (verificado por el proveedor) -> se enlaza
        $usuario = Usuario::where('correo', $perfilExterno->getEmail())->first();

        if (! $usuario) {
            // 3. Usuario totalmente nuevo -> se crea con perfil/racha vacios
            $usuario = Usuario::create([
                'nombre' => $perfilExterno->getName() ?? $perfilExterno->getNickname() ?? 'Atleta',
                'correo' => $perfilExterno->getEmail(),
                // Contrasena aleatoria e inutilizable: esta cuenta solo se usa via login social.
                'contrasena' => Hash::make(Str::random(40)),
            ]);

            \App\Models\PerfilUsuario::create(['usuario_id' => $usuario->id]);
            \App\Models\Racha::create(['usuario_id' => $usuario->id]);
        }

        CuentaSocial::create([
            'usuario_id' => $usuario->id,
            'proveedor' => $provider,
            'proveedor_id' => $perfilExterno->getId(),
        ]);

        Auth::login($usuario);

        return redirect('/')->with('msg', '¡Bienvenido a SinergyFit!');
    }

    // Mostrar formulario de "completar perfil" (altas por login social sin estos datos)
    public function completarPerfilForm()
    {
        return view('auth.completar-perfil', [
            'yaAceptoTerminos' => (bool) Auth::user()->terminos_aceptados_en,
        ]);
    }

    // Procesar "completar perfil"
    public function guardarPerfilCompletado(Request $request)
    {
        $usuario = Auth::user();
        $yaAceptoTerminos = (bool) $usuario->terminos_aceptados_en;

        $request->validate([
            'apellidos' => ['required', 'string', 'max:255'],
            'edad' => ['required', 'numeric', 'min:10', 'max:100'],
            'altura' => ['required', 'numeric', 'min:50', 'max:250'],
            'peso' => ['required', 'numeric', 'min:20', 'max:300'],
            'genero' => ['required', 'string', 'in:Hombre,Mujer'],
            'nivel_actividad' => ['required', 'string', 'in:Sedentario,Ligero,Moderado,Intenso,Muy Intenso'],
            // Solo obligatorio si todavia no habia aceptado (p.ej. alta nueva por Google)
            'acepta_terminos' => [$yaAceptoTerminos ? 'nullable' : 'accepted'],
        ], [
            'acepta_terminos.accepted' => 'Debes aceptar la Política de Privacidad y los Términos y Condiciones para continuar.',
        ]);

        $perfil = $usuario->perfil ?? \App\Models\PerfilUsuario::create(['usuario_id' => $usuario->id]);
        $perfil->update([
            'apellidos' => $request->apellidos,
            'edad' => $request->edad,
            'altura' => $request->altura,
            'genero' => $request->genero,
            'nivel_actividad' => $request->nivel_actividad,
        ]);

        \App\Models\Metrica::create([
            'usuario_id' => $usuario->id,
            'peso' => $request->peso,
            'altura' => $request->altura,
            'fecha_registro' => now()->toDateString(),
        ]);

        if (! $yaAceptoTerminos) {
            $usuario->forceFill(['terminos_aceptados_en' => now()])->save();
        }

        return redirect('/')->with('msg', '¡Perfil completado! Ya puedes usar SinergyFit.');
    }

    // Procesar Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('msg', 'Has cerrado sesión correctamente.');
    }
}
