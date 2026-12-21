<?php

namespace App\Http\Controllers;

class FormationController extends Controller
{
    private array $formations = [
        'web' => ['titre' => 'Développement web', 'duree' => '3 ans', 'description' => 'Concevoir des sites et des applications.', 'matieres' => ['HTML et CSS', 'JavaScript', 'Laravel']],
        'reseaux' => ['titre' => 'Réseaux', 'duree' => '3 ans', 'description' => 'Installer et administrer des réseaux.', 'matieres' => ['Linux', 'Routage', 'Serveurs']],
        'cybersecurite' => ['titre' => 'Cybersécurité', 'duree' => '3 ans', 'description' => 'Protéger les systèmes et les données.', 'matieres' => ['Cryptographie', 'Sécurité réseau', 'Audit']],
        'data' => ['titre' => 'Data', 'duree' => '2 ans', 'description' => 'Analyser des données pour aider à décider.', 'matieres' => ['Python', 'SQL', 'Statistiques']],
        'embarque' => ['titre' => 'Systèmes embarqués', 'duree' => '3 ans', 'description' => 'Programmer des objets connectés.', 'matieres' => ['Arduino', 'Langage C', 'Capteurs']],
    ];

    public function index()
    {
        return view('accueil', ['formations' => $this->formations]);
    }

    public function show(string $slug)
    {
        abort_unless(isset($this->formations[$slug]), 404);

        return view('formation', ['formation' => $this->formations[$slug]]);
    }
}