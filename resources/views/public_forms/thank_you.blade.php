<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Gracias por tu respuesta!</title>
    <!-- Incluye Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans antialiased flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-8 rounded-lg shadow-md text-center max-w-md w-full">
        <div class="text-green-500 text-6xl mb-6">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1 class="text-4xl font-bold text-gray-800 mb-4">¡Gracias por tu respuesta!</h1>
        <p class="text-gray-600 text-lg mb-8">Tu respuesta al formulario "<span class="font-semibold">{{ $form->title }}</span>" ha sido enviada exitosamente.</p>
        <a href="{{ url('/') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded-md shadow-md focus:outline-none focus:shadow-outline text-lg">
            <i class="fas fa-home mr-2"></i> Volver al Inicio
        </a>
    </div>
</body>
</html>
