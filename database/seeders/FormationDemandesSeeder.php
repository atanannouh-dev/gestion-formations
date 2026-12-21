<?php

namespace Database\Seeders;

use App\Models\Demande;
use App\Models\Formation;
use Illuminate\Database\Seeder;

class FormationDemandesSeeder extends Seeder
{
    public function run(): void
    {
        $formations = [
            [
                'titre' => 'Développement Web Full Stack',
                'description' => 'Apprenez à créer des applications web modernes, du frontend au backend.',
                'prix' => 4500,
                'duree' => 60,
            ],
            [
                'titre' => 'Design UI/UX',
                'description' => 'Concevez des interfaces accessibles et des expériences utilisateur intuitives.',
                'prix' => 3500,
                'duree' => 40,
            ],
            [
                'titre' => 'Marketing Digital',
                'description' => 'Maîtrisez les bases du référencement, des réseaux sociaux et de la publicité en ligne.',
                'prix' => 2800,
                'duree' => 32,
            ],
            [
                'titre' => 'Gestion de projet Agile',
                'description' => 'Organisez vos projets avec les méthodes Scrum et Kanban.',
                'prix' => 3200,
                'duree' => 36,
            ],
            [
                'titre' => 'Analyse de données avec Python',
                'description' => 'Préparez, analysez et présentez des données avec Python.',
                'prix' => 5200,
                'duree' => 48,
            ],
            [
                'titre' => 'Cybersécurité - Fondamentaux',
                'description' => 'Découvrez les bonnes pratiques pour sécuriser les systèmes et les données.',
                'prix' => 4800,
                'duree' => 42,
            ],
            [
                'titre' => 'Comptabilité et finance',
                'description' => 'Comprenez les principes de comptabilité et le suivi financier d’une activité.',
                'prix' => 3000,
                'duree' => 30,
            ],
            [
                'titre' => 'Communication professionnelle',
                'description' => 'Renforcez vos compétences de communication écrite et orale au travail.',
                'prix' => 1800,
                'duree' => 20,
            ],
            [
                'titre' => 'Bureautique avancée',
                'description' => 'Gagnez en efficacité avec les outils de traitement de texte et de tableur.',
                'prix' => 1500,
                'duree' => 16,
            ],
            [
                'titre' => 'Entrepreneuriat et création d’entreprise',
                'description' => 'Structurez une idée, construisez un projet et préparez son lancement.',
                'prix' => 3500,
                'duree' => 34,
            ],
        ];

        foreach ($formations as $formationData) {
            if (Formation::count() >= 10) {
                break;
            }

            Formation::firstOrCreate(
                ['titre' => $formationData['titre']],
                $formationData,
            );
        }

        $demandes = [
            ['nom_complet' => 'Amal Benali', 'date_demande' => '2026-10-01', 'statut' => 'En attente'],
            ['nom_complet' => 'Youssef Amrani', 'date_demande' => '2026-10-03', 'statut' => 'Acceptée'],
            ['nom_complet' => 'Salma Idrissi', 'date_demande' => '2026-10-05', 'statut' => 'En attente'],
            ['nom_complet' => 'Omar El Fassi', 'date_demande' => '2026-10-07', 'statut' => 'Refusée'],
            ['nom_complet' => 'Nadia Alaoui', 'date_demande' => '2026-10-09', 'statut' => 'Acceptée'],
            ['nom_complet' => 'Mehdi Tazi', 'date_demande' => '2026-10-11', 'statut' => 'En attente'],
            ['nom_complet' => 'Imane Chraibi', 'date_demande' => '2026-10-13', 'statut' => 'Acceptée'],
            ['nom_complet' => 'Hamza Berrada', 'date_demande' => '2026-10-15', 'statut' => 'En attente'],
            ['nom_complet' => 'Sara Lahlou', 'date_demande' => '2026-10-17', 'statut' => 'Refusée'],
            ['nom_complet' => 'Anas Bennani', 'date_demande' => '2026-10-19', 'statut' => 'Acceptée'],
        ];

        $availableFormations = Formation::query()
            ->orderBy('id')
            ->limit(count($demandes))
            ->get();

        foreach ($demandes as $index => $demandeData) {
            if (Demande::count() >= 10) {
                break;
            }

            $formation = $availableFormations->get($index);

            if ($formation === null) {
                throw new \LogicException('Ten formations are required before seeding training requests.');
            }

            Demande::firstOrCreate(
                [
                    'nom_complet' => $demandeData['nom_complet'],
                    'id_formation' => $formation->id,
                ],
                [
                    'date_demande' => $demandeData['date_demande'],
                    'statut' => $demandeData['statut'],
                ],
            );
        }
    }
}
