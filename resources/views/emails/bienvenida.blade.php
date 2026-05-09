<x-mail::message>
# ¡Bienvenido a la Agencia, {{ $user->name }}!

Tu registro en nuestra plataforma ha sido completado con éxito. Ya puedes empezar a explorar nuestro catálogo de destinos y armar el viaje de tus sueños[cite: 244, 245].

<x-mail::panel>
**Tus datos de acceso:**
* **Correo:** {{ $user->email }}
* **Teléfono registrado:** {{ $user->phone ?? 'No especificado' }}
</x-mail::panel>

Puedes iniciar sesión en cualquier momento para ver nuestras ofertas[cite: 249].

<x-mail::button :url="route('login')" color="primary">
Ir al Sistema
</x-mail::button>

Si tienes alguna duda, responde a este correo y un agente te atenderá de inmediato[cite: 255].

Saludos,<br>
{{ config('app.name') }} [cite: 257]
</x-mail::message>