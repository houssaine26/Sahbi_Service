<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Prestataire;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@servicehub.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
            'email_verified_at' => now(),
        ]);

        // Client users
        $clientsData = [
            ['name' => 'Sophie Martin',    'email' => 'sophie@techcorp.fr',    'phone' => '+33 6 12 34 56 78', 'company' => 'TechCorp SA',       'address' => '12 Rue de la Paix, Paris'],
            ['name' => 'Karim Benali',     'email' => 'karim@innovate.ma',     'phone' => '+212 6 61 23 45 67','company' => 'Innovate Maroc',     'address' => 'Avenue Hassan II, Casablanca'],
            ['name' => 'Lucie Fontaine',   'email' => 'lucie@mediagency.fr',   'phone' => '+33 1 40 20 30 40', 'company' => 'Media Agency',       'address' => '5 Boulevard Haussmann, Paris'],
            ['name' => 'Youssef El Fassi', 'email' => 'youssef@startupma.ma',  'phone' => '+212 5 22 11 22 33','company' => 'StartupMA',          'address' => 'Technopark Rabat'],
            ['name' => 'Clara Dupont',     'email' => 'clara@designstudio.fr', 'phone' => '+33 6 78 90 12 34', 'company' => 'Design Studio',      'address' => '88 Rue du Faubourg, Lyon'],
            ['name' => 'Mehdi Tazi',       'email' => 'mehdi@ecomma.ma',       'phone' => '+212 6 70 80 90 10','company' => 'E-Commerce MA',      'address' => 'Marina Casablanca'],
        ];

        $clients = [];
        foreach ($clientsData as $data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make('password'),
                'role'     => 'client',
                'email_verified_at' => now(),
            ]);
            $clients[] = Client::create([
                'user_id' => $user->id,
                'phone'   => $data['phone'],
                'company' => $data['company'],
                'address' => $data['address'],
            ]);
        }

        // Prestataire users
        $prestatairesData = [
            ['name' => 'Antoine Lefebvre', 'email' => 'antoine@devpro.fr',    'phone' => '+33 6 55 44 33 22', 'specialty' => 'Développement Web',      'hourly_rate' => 85.00,  'availability' => 'available'],
            ['name' => 'Nadia Cherkaoui',  'email' => 'nadia@uxdesign.ma',    'phone' => '+212 6 64 55 44 33','specialty' => 'UX/UI Design',           'hourly_rate' => 70.00,  'availability' => 'busy'],
            ['name' => 'Pierre Moreau',    'email' => 'pierre@devops.fr',     'phone' => '+33 6 11 22 33 44', 'specialty' => 'DevOps & Cloud',         'hourly_rate' => 95.00,  'availability' => 'available'],
            ['name' => 'Amina Bensouda',   'email' => 'amina@seoagency.ma',   'phone' => '+212 6 55 66 77 88','specialty' => 'SEO & Marketing Digital','hourly_rate' => 60.00,  'availability' => 'available'],
            ['name' => 'Thomas Bernard',   'email' => 'thomas@mobildev.fr',   'phone' => '+33 7 22 33 44 55', 'specialty' => 'Développement Mobile',   'hourly_rate' => 90.00,  'availability' => 'unavailable'],
            ['name' => 'Fatima Zahra',     'email' => 'fatima@datasci.ma',    'phone' => '+212 6 99 88 77 66','specialty' => 'Data Science & IA',      'hourly_rate' => 110.00, 'availability' => 'busy'],
        ];

        $prestataires = [];
        foreach ($prestatairesData as $data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make('password'),
                'role'     => 'prestataire',
                'email_verified_at' => now(),
            ]);
            $prestataires[] = Prestataire::create([
                'user_id'      => $user->id,
                'phone'        => $data['phone'],
                'specialty'    => $data['specialty'],
                'hourly_rate'  => $data['hourly_rate'],
                'availability' => $data['availability'],
            ]);
        }

        // Services (contracts)
        $services = [
            ['title' => 'Refonte Site Vitrine',       'client_id' => 1, 'prestataire_id' => 1, 'status' => 'completed', 'start_date' => '2024-01-10', 'end_date' => '2024-03-15', 'amount' => 4800.00,  'description' => 'Refonte complète du site vitrine avec design moderne et responsive.'],
            ['title' => 'Application Mobile iOS',     'client_id' => 2, 'prestataire_id' => 5, 'status' => 'ongoing',   'start_date' => '2024-03-01', 'end_date' => '2024-06-30', 'amount' => 12000.00, 'description' => "Développement d'une application iOS pour la gestion des commandes."],
            ['title' => 'Audit UX Dashboard',         'client_id' => 3, 'prestataire_id' => 2, 'status' => 'completed', 'start_date' => '2024-02-05', 'end_date' => '2024-02-20', 'amount' => 2100.00,  'description' => 'Audit et refonte UX du dashboard analytique client.'],
            ['title' => 'Migration AWS',              'client_id' => 4, 'prestataire_id' => 3, 'status' => 'ongoing',   'start_date' => '2024-03-15', 'end_date' => null,          'amount' => 7500.00,  'description' => "Migration complète de l'infrastructure vers AWS avec CI/CD."],
            ['title' => 'Campagne SEO Nationale',     'client_id' => 1, 'prestataire_id' => 4, 'status' => 'ongoing',   'start_date' => '2024-02-01', 'end_date' => '2024-07-31', 'amount' => 3600.00,  'description' => "Optimisation SEO sur 6 mois pour améliorer le positionnement Google."],
            ['title' => 'Analyse Données Ventes',     'client_id' => 5, 'prestataire_id' => 6, 'status' => 'pending',   'start_date' => '2024-04-01', 'end_date' => '2024-05-31', 'amount' => 5500.00,  'description' => 'Analyse prédictive des ventes avec modèles de machine learning.'],
            ['title' => 'Boutique E-commerce',        'client_id' => 6, 'prestataire_id' => 1, 'status' => 'ongoing',   'start_date' => '2024-03-20', 'end_date' => null,          'amount' => 9200.00,  'description' => 'Création boutique e-commerce avec paiement Stripe et gestion stock.'],
            ['title' => 'Design System',              'client_id' => 3, 'prestataire_id' => 2, 'status' => 'pending',   'start_date' => '2024-04-15', 'end_date' => '2024-06-15', 'amount' => 4200.00,  'description' => "Création d'un design system cohérent pour toute la gamme de produits."],
            ['title' => 'Infrastructure Kubernetes',  'client_id' => 2, 'prestataire_id' => 3, 'status' => 'cancelled', 'start_date' => '2024-01-20', 'end_date' => '2024-02-28', 'amount' => 6000.00,  'description' => 'Mise en place de clusters Kubernetes pour le déploiement.'],
            ['title' => 'Chatbot IA Support',         'client_id' => 4, 'prestataire_id' => 6, 'status' => 'pending',   'start_date' => '2024-05-01', 'end_date' => null,          'amount' => 8800.00,  'description' => "Développement d'un chatbot IA pour le support client automatisé."],
        ];

        foreach ($services as $data) {
            Service::create($data);
        }
    }
}
