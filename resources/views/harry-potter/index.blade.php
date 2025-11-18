<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Harry Potter - Personajes y Hechizos</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .house-gryffindor { background: linear-gradient(135deg, #740001 0%, #ae0001 100%); }
        .house-slytherin { background: linear-gradient(135deg, #1a472a 0%, #2a623d 100%); }
        .house-hufflepuff { background: linear-gradient(135deg, #ecb939 0%, #f0c75e 100%); }
        .house-ravenclaw { background: linear-gradient(135deg, #0e1a40 0%, #222f5b 100%); }
        .house-other { background: linear-gradient(135deg, #4a5568 0%, #718096 100%); }
    </style>
</head>
<body class="bg-gray-900 text-white">
    <!-- Header -->
    <header class="bg-gradient-to-r from-purple-900 via-indigo-900 to-blue-900 py-8 shadow-2xl">
        <div class="container mx-auto px-4">
            <h1 class="text-5xl font-bold text-center mb-2">El Mundo de Harry Potter</h1>
            <p class="text-center text-gray-300 text-lg">Explora personajes, casas y hechizos mágicos</p>
        </div>
    </header>

    @if(isset($error))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-red-600 text-white p-4 rounded-lg">
                {{ $error }}
            </div>
        </div>
    @endif

    <div class="container mx-auto px-4 py-8">
        <!-- Nivel 1: Todos los Personajes -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-yellow-400">Todos los Personajes</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($characters as $character)
                    <a href="{{ route('harry-potter.show', $character['id']) }}" class="block">
                        <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg hover:shadow-2xl transform hover:scale-105 transition duration-300 cursor-pointer">
                            <div class="h-64 bg-gray-700 flex items-center justify-center overflow-hidden">
                                @if($character['image'])
                                    <img src="{{ $character['image'] }}" alt="{{ $character['name'] }}" class="w-full h-full object-cover">
                                @else
                                    
                                @endif
                            </div>
                            <div class="p-4">
                                <h3 class="text-xl font-bold mb-2">{{ $character['name'] }}</h3>
                                <div class="space-y-1 text-sm">
                                    <p class="text-gray-400">
                                        <span class="font-semibold">Casa:</span> 
                                        <span class="text-yellow-300">{{ $character['house'] ?: 'Desconocida' }}</span>
                                    </p>
                                    <p class="text-gray-400">
                                        <span class="font-semibold">Especie:</span> {{ $character['species'] ?: 'N/A' }}
                                    </p>
                                    @if($character['dateOfBirth'])
                                        <p class="text-gray-400">
                                            <span class="font-semibold">Nacimiento:</span> {{ $character['dateOfBirth'] }}
                                        </p>
                                    @endif
                                    <p class="text-gray-400">
                                        <span class="font-semibold">Actor:</span> {{ $character['actor'] ?: 'N/A' }}
                                    </p>
                                </div>
                                <div class="mt-3">
                                    <span class="text-sm text-blue-400 hover:text-blue-300">Ver detalles →</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <p class="text-gray-400 col-span-4">No se encontraron personajes.</p>
                @endforelse
            </div>
        </section>

        <!-- Nivel 2: Personajes por Casa -->
        <section class="mb-12">
            <h2 class="text-3xl font-bold mb-6 text-yellow-400">Personajes por Casa de Hogwarts</h2>
            
            @foreach($houses as $houseName => $houseCharacters)
                @if(count($houseCharacters) > 0)
                    <div class="mb-8">
                        <h3 class="text-2xl font-bold mb-4 flex items-center gap-2">
                            {{ $houseName }}
                        </h3>
                        
                        <div class="house-{{ strtolower($houseName) }} rounded-lg p-6 shadow-xl">
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach($houseCharacters as $character)
                                    <div class="bg-black bg-opacity-30 backdrop-blur-sm rounded-lg p-4 hover:bg-opacity-50 transition">
                                        <div class="flex items-start gap-3">
                                            <div class="w-16 h-16 rounded-full bg-gray-700 flex items-center justify-center overflow-hidden flex-shrink-0">
                                                @if($character['image'])
                                                    <img src="{{ $character['image'] }}" alt="{{ $character['name'] }}" class="w-full h-full object-cover">
                                                @else
                                                    <span class="text-2xl">🧙</span>
                                                @endif
                                            </div>
                                            <div class="flex-1">
                                                <h4 class="font-bold text-lg mb-1">{{ $character['name'] }}</h4>
                                                <p class="text-sm text-gray-200">{{ $character['species'] }}</p>
                                                @if($character['patronus'])
                                                    <p class="text-sm text-gray-300 mt-1">
                                                        <span class="font-semibold">Patronus:</span> {{ $character['patronus'] }}
                                                    </p>
                                                @endif
                                                @if(isset($character['wand']) && $character['wand']['wood'])
                                                    <p class="text-sm text-gray-300 mt-1">
                                                        <span class="font-semibold">Varita:</span> 
                                                        {{ $character['wand']['wood'] }} 
                                                        @if($character['wand']['core'])
                                                            ({{ $character['wand']['core'] }})
                                                        @endif
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        </section>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 py-6 mt-12">
        <div class="container mx-auto px-4 text-center text-gray-400">
            <p>Datos proporcionados por <a href="https://hp-api.onrender.com/" target="_blank" class="text-yellow-400 hover:underline">HP-API</a></p>
            <p class="mt-2">🪄 El mundo mágico de Harry Potter™ © Warner Bros.</p>
        </div>
    </footer>
</body>
</html>