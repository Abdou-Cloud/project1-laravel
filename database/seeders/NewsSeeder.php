<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create 6 Dutch news items with recent dates (most recent first)
        \App\Models\News::create([
            'title' => 'Nieuwe functie: nieuws liken',
            'content' => 'Vanaf nu kan je nieuwsartikels liken. Zo kan je snel tonen welke artikels je interessant vindt. Likes worden gekoppeld aan je account en blijven dus bewaard. Op elk artikel zie je ook hoeveel likes het al heeft gekregen.',
            'image_path' => null,
            'published_at' => now()->subDays(1),
        ]);

        \App\Models\News::create([
            'title' => 'Admin beheer: gebruikers en rechten',
            'content' => 'Admins kunnen gebruikers beheren via het admin-panel: nieuwe gebruikers aanmaken, een gebruiker adminrechten geven of afnemen, en een overzicht bekijken van alle accounts. Dit zorgt voor een veilige en gecontroleerde manier om de website te beheren.',
            'image_path' => null,
            'published_at' => now()->subDays(3),
        ]);

        \App\Models\News::create([
            'title' => 'Publieke profielen voor elke gebruiker',
            'content' => 'Elke gebruiker heeft nu een publieke profielpagina die ook zichtbaar is voor bezoekers zonder account. Als ingelogde gebruiker kan je je eigen gegevens aanpassen en een profielfoto uploaden. Zo kan je profiel persoonlijker en vollediger worden.',
            'image_path' => null,
            'published_at' => now()->subDays(7),
        ]);

        \App\Models\News::create([
            'title' => 'Contactformulier verbeterd',
            'content' => 'Het contactformulier werd gebruiksvriendelijker gemaakt. Velden worden duidelijk gevalideerd en na het versturen krijg je feedback via een melding. Admins ontvangen de berichten en kunnen ze beheren via het admin-gedeelte.',
            'image_path' => null,
            'published_at' => now()->subDays(14),
        ]);

        \App\Models\News::create([
            'title' => 'Nieuwsartikels: overzicht + detailpagina',
            'content' => 'Vanaf vandaag kan je al onze nieuwsberichten bekijken via het nieuws-overzicht. Klik op een artikel om de volledige inhoud te lezen op de detailpagina. Zo blijft de website overzichtelijk én kan elke bezoeker makkelijk volgen wat er nieuw is.',
            'image_path' => null,
            'published_at' => now()->subDays(21),
        ]);

        \App\Models\News::create([
            'title' => 'Nieuwe FAQ-pagina staat live',
            'content' => 'Goed nieuws: onze FAQ-pagina staat nu online. Je vindt de meest gestelde vragen netjes per categorie, zodat je sneller het juiste antwoord vindt. Mis je toch iets? Onderaan de FAQ-pagina kan je zelf een vraag voorstellen. We bekijken alle suggesties en voegen de beste vragen toe.',
            'image_path' => null,
            'published_at' => now()->subDays(28),
        ]);
    }
}
