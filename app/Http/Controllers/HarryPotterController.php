<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HarryPotterController extends Controller
{
    private $apiUrl = 'https://hp-api.onrender.com/api';

    public function index()
    {
        try {
            // Nivel 1: Obtener todos los personajes
            $characters = Http::get("{$this->apiUrl}/characters")->json();
            
            // Limitar a los primeros 20 personajes
            $characters = array_slice($characters, 0, 20);
            
            // Nivel 2: Organizar por casas
            $houses = [
                'Gryffindor' => [],
                'Slytherin' => [],
                'Hufflepuff' => [],
                'Ravenclaw' => [],
                'Other' => []
            ];
            
            foreach ($characters as $character) {
                $house = $character['house'] ?? 'Other';
                if (!isset($houses[$house])) {
                    $house = 'Other';
                }
                $houses[$house][] = $character;
            }
            
            // Nivel 3: Obtener información adicional de hechizos
            $spells = Http::get("{$this->apiUrl}/spells")->json();
            $spells = array_slice($spells, 0, 15);
            
            return view('harry-potter.index', compact('characters', 'houses', 'spells'));
            
        } catch (\Exception $e) {
            return view('harry-potter.index', [
                'characters' => [],
                'houses' => [
                    'Gryffindor' => [],
                    'Slytherin' => [],
                    'Hufflepuff' => [],
                    'Ravenclaw' => [],
                    'Other' => []
                ],
                'spells' => [],
                'error' => 'Error al conectar con la API: ' . $e->getMessage()
            ]);
        }
    }

    public function show($id)
    {
        try {
            $characters = Http::get("{$this->apiUrl}/characters")->json();
            
            // Buscar el personaje por ID
            $character = collect($characters)->firstWhere('id', $id);
            
            if (!$character) {
                return redirect()->route('harry-potter.index')
                    ->with('error', 'Personaje no encontrado');
            }
            
            // Obtener todos los hechizos
            $spellsResponse = Http::timeout(10)->get("{$this->apiUrl}/spells");
            $allSpells = $spellsResponse->successful() ? $spellsResponse->json() : [];
            
            // Seleccionar hechizos aleatorios para el personaje (simulación)
            // Como la API no tiene relación directa entre personajes y hechizos,
            // asignamos algunos hechizos de manera aleatoria basados en la casa
            $characterSpells = $this->getCharacterSpells($character, $allSpells);
            
            return view('harry-potter.show', compact('character', 'characterSpells'));
        } catch (\Exception $e) {
            return redirect()->route('harry-potter.index')
                ->with('error', 'Error al cargar el personaje');
        }
    }
    
    private function getCharacterSpells($character, $allSpells)
    {
        // Si no hay hechizos disponibles, retornar array vacío
        if (empty($allSpells)) {
            return [];
        }
        
        // Número de hechizos según el tipo de personaje
        $spellCount = 3;
        
        if ($character['hogwartsStaff']) {
            $spellCount = 8; // Profesores conocen más hechizos
        } elseif ($character['hogwartsStudent']) {
            $spellCount = 5; // Estudiantes conocen algunos hechizos
        }
        
        // Mezclar los hechizos y tomar una cantidad aleatoria
        shuffle($allSpells);
        return array_slice($allSpells, 0, min($spellCount, count($allSpells)));
    }
}