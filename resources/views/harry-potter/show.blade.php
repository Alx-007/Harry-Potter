<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $character['name'] }} - Harry Potter</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .house-gryffindor { background: linear-gradient(135deg, #740001 0%, #ae0001 100%); }
        .house-slytherin { background: linear-gradient(135deg, #1a472a 0%, #2a623d 100%); }
        .house-hufflepuff { background: linear-gradient(135deg, #ecb939 0%, #f0c75e 100%); }
        .house-ravenclaw { background: linear-gradient(135deg, #0e1a40 0%, #222f5b 100%); }
        .house-other { background: linear-gradient(135deg, #4a5568 0%, #718096 100%); }
        
        #spellsSection {
            display: none;
        }
        
        #spellsSection.show {
            display: block;
            animation: fadeIn 0.3s ease-in;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
    <script>
        function toggleSpells() {
            const spellsSection = document.getElementById('spellsSection');
            const btn = document.getElementById('spellsBtn');
            
            if (spellsSection.classList.contains('show')) {
                spellsSection.classList.remove('show');
                btn.textContent = '🪄 Ver Hechizos del Personaje';
            } else {
                spellsSection.classList.add('show');
                btn.textContent = '✖ Ocultar Hechizos';
                spellsSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }
    </script>
</head>
<body class="bg-gray-900 text-white">
    <!-- Header -->
    <header class="bg-gradient-to-r from-purple-900 via-indigo-900 to-blue-900 py-6 shadow-2xl">
        <div class="container mx-auto px-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('harry-potter.index') }}" class="text-white hover:text-yellow-400 transition">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
                <div>
                    <h1 class="text-4xl font-bold">{{ $character['name'] }}</h1>
                    <p class="text-gray-300">Detalles del personaje</p>
                </div>
            </div>
        </div>
    </header>

    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Imagen del personaje -->
            <div class="lg:col-span-1">
                <div class="sticky top-8">
                    <div class="bg-gray-800 rounded-lg overflow-hidden shadow-2xl">
                        <div class="aspect-[3/4] bg-gray-700 flex items-center justify-center">
                            @if($character['image'])
                                <img src="{{ $character['image'] }}" alt="{{ $character['name'] }}" class="w-full h-full object-cover">
                            @else
                                <span class="text-9xl">🧙</span>
                            @endif
                        </div>
                        @if($character['house'])
                            <div class="house-{{ strtolower($character['house']) }} p-4 text-center">
                                <p class="text-2xl font-bold">{{ $character['house'] }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Información del personaje -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Información Básica -->
                <div class="bg-gray-800 rounded-lg p-6 shadow-xl">
                    <h2 class="text-2xl font-bold text-yellow-400 mb-4">Información Básica</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-400 text-sm">Nombre completo</p>
                            <p class="text-lg font-semibold">{{ $character['name'] }}</p>
                        </div>
                        @if(isset($character['alternate_names']) && count($character['alternate_names']) > 0)
                            <div>
                                <p class="text-gray-400 text-sm">Nombres alternativos</p>
                                <p class="text-lg font-semibold">{{ implode(', ', $character['alternate_names']) }}</p>
                            </div>
                        @endif
                        <div>
                            <p class="text-gray-400 text-sm">Especie</p>
                            <p class="text-lg font-semibold">{{ $character['species'] ?: 'Desconocida' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm">Género</p>
                            <p class="text-lg font-semibold">
                                {{ $character['gender'] === 'male' ? 'Masculino' : ($character['gender'] === 'female' ? 'Femenino' : 'N/A') }}
                            </p>
                        </div>
                        @if($character['dateOfBirth'])
                            <div>
                                <p class="text-gray-400 text-sm">Fecha de nacimiento</p>
                                <p class="text-lg font-semibold">{{ $character['dateOfBirth'] }}</p>
                            </div>
                        @endif
                        @if($character['yearOfBirth'])
                            <div>
                                <p class="text-gray-400 text-sm">Año de nacimiento</p>
                                <p class="text-lg font-semibold">{{ $character['yearOfBirth'] }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Casa y Afiliaciones -->
                <div class="bg-gray-800 rounded-lg p-6 shadow-xl">
                    <h2 class="text-2xl font-bold text-yellow-400 mb-4">Casa y Afiliaciones</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-gray-400 text-sm">Casa de Hogwarts</p>
                            <p class="text-lg font-semibold">{{ $character['house'] ?: 'No asignada' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm">Estudiante</p>
                            <p class="text-lg font-semibold">{{ $character['hogwartsStudent'] ? 'Sí' : 'No' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm">Profesor</p>
                            <p class="text-lg font-semibold">{{ $character['hogwartsStaff'] ? 'Sí' : 'No' }}</p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm">Ascendencia</p>
                            <p class="text-lg font-semibold">{{ $character['ancestry'] ?: 'Desconocida' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Características Mágicas -->
                <div class="bg-gradient-to-br from-purple-900 to-indigo-900 rounded-lg p-6 shadow-xl">
                    <h2 class="text-2xl font-bold text-yellow-400 mb-4">Características Mágicas</h2>
                    <div class="space-y-4">
                        @if($character['patronus'])
                            <div class="bg-black bg-opacity-30 backdrop-blur-sm rounded-lg p-4">
                                <p class="text-gray-300 text-sm mb-1">Patronus</p>
                                <p class="text-2xl font-bold">{{ ucfirst($character['patronus']) }}</p>
                            </div>
                        @endif
                        
                        @if(isset($character['wand']) && ($character['wand']['wood'] || $character['wand']['core']))
                            <div class="bg-black bg-opacity-30 backdrop-blur-sm rounded-lg p-4">
                                <p class="text-gray-300 text-sm mb-2">Varita Mágica</p>
                                <div class="space-y-1">
                                    @if($character['wand']['wood'])
                                        <p class="text-lg"><span class="text-gray-400">Madera:</span> <span class="font-semibold">{{ ucfirst($character['wand']['wood']) }}</span></p>
                                    @endif
                                    @if($character['wand']['core'])
                                        <p class="text-lg"><span class="text-gray-400">Núcleo:</span> <span class="font-semibold">{{ ucfirst($character['wand']['core']) }}</span></p>
                                    @endif
                                    @if($character['wand']['length'])
                                        <p class="text-lg"><span class="text-gray-400">Longitud:</span> <span class="font-semibold">{{ $character['wand']['length'] }} pulgadas</span></p>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <div class="bg-black bg-opacity-30 backdrop-blur-sm rounded-lg p-4">
                            <p class="text-gray-300 text-sm mb-1">¿Es mago?</p>
                            <p class="text-2xl font-bold">{{ $character['wizard'] ? 'Sí' : 'No' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Información del Actor -->
                @if($character['actor'])
                    <div class="bg-gray-800 rounded-lg p-6 shadow-xl">
                        <h2 class="text-2xl font-bold text-yellow-400 mb-4">Actor/Actriz</h2>
                        <div class="space-y-2">
                            <p class="text-lg"><span class="text-gray-400">Interpretado por:</span> <span class="font-semibold text-xl">{{ $character['actor'] }}</span></p>
                            @if($character['alternate_actors'] && count($character['alternate_actors']) > 0)
                                <p class="text-lg"><span class="text-gray-400">Otros actores:</span> <span class="font-semibold">{{ implode(', ', $character['alternate_actors']) }}</span></p>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Estado Vital -->
                <div class="bg-gray-800 rounded-lg p-6 shadow-xl">
                    <h2 class="text-2xl font-bold text-yellow-400 mb-4">Estado</h2>
                    <div class="flex items-center gap-3">
                        @if($character['alive'])
                            <div>
                                <p class="text-2xl font-bold text-green-400">Vivo</p>
                                <p class="text-gray-400">Este personaje sigue con vida</p>
                            </div>
                        @else
                            <div>
                                <p class="text-2xl font-bold text-red-400">Fallecido</p>
                                <p class="text-gray-400">Este personaje ha fallecido</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Hechizos del Personaje (Oculto por defecto) -->
                <div id="spellsSection" class="mt-8 bg-gradient-to-br from-purple-900 to-indigo-900 rounded-lg p-6 shadow-xl">
                    <h2 class="text-2xl font-bold text-yellow-400 mb-4 flex items-center gap-2">
                         Hechizos del Personaje
                    </h2>
                    <p class="text-gray-300 mb-4 text-sm">
                        @if($character['hogwartsStaff'])
                            Como profesor de Hogwarts, {{ $character['name'] }} domina varios hechizos avanzados.
                        @elseif($character['hogwartsStudent'])
                            Como estudiante de Hogwarts, {{ $character['name'] }} ha aprendido estos hechizos.
                        @else
                            {{ $character['name'] }} conoce estos hechizos del mundo mágico.
                        @endif
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @forelse($characterSpells as $spell)
                            <div class="bg-black bg-opacity-40 backdrop-blur-sm rounded-lg p-4 hover:bg-opacity-60 transition border border-purple-500">
                                <div class="flex items-start gap-3">
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-yellow-300 mb-1">{{ $spell['name'] }}</h3>
                                        <p class="text-gray-200 text-sm leading-relaxed">{{ $spell['description'] ?? 'Hechizo mágico del mundo de Harry Potter' }}</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-2 text-center py-8">
                                <p class="text-gray-400">No hay información disponible sobre los hechizos de este personaje.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Botones de acción -->
                <div class="flex flex-wrap gap-4 justify-center pt-4">
                    <button onclick="toggleSpells()" id="spellsBtn"
                            class="inline-block bg-gradient-to-r from-yellow-600 to-orange-600 hover:from-yellow-700 hover:to-orange-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transform hover:scale-105 transition duration-300">
                        Ver Hechizos del Personaje
                    </button>
                
                    <a href="{{ route('harry-potter.index') }}" 
                       class="inline-block bg-gradient-to-r from-purple-600 to-blue-600 hover:from-purple-700 hover:to-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transform hover:scale-105 transition duration-300">
                        ← Volver a todos los personajes
                    </a>
                
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 py-6 mt-12">
        <div class="container mx-auto px-4 text-center text-gray-400">
            <p>Datos proporcionados por <a href="https://hp-api.onrender.com/" target="_blank" class="text-yellow-400 hover:underline">HP-API</a></p>
            <p class="mt-2">El mundo mágico de Harry Potter™ © Warner Bros.</p>
        </div>
    </footer>
</body>
</html>