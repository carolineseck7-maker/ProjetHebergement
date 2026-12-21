<?php

namespace App\Http\Controllers;

class FormationController extends Controller
{
    public function index()
    {
        $nom = 'Institut Teranga';
        $presentation = 'Un établissement qui forme les étudiants aux métiers du numérique.';
        $formations = [
            ['titre' => 'Développement web', 'description' => 'Créer des sites et des applications avec HTML, JavaScript et Laravel.'],
            ['titre' => 'Réseaux', 'description' => 'Installer et administrer des réseaux et des serveurs Linux.'],
            ['titre' => 'Cybersécurité', 'description' => 'Protéger les systèmes et les données contre les attaques.'],
        ];

        return view('accueil', compact('nom', 'presentation', 'formations'));
    }
}