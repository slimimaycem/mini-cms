<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PostController extends Controller
{
    private function posts(): array
    {
        return [
            'bienvenue-sur-mini-cms' => [
                'slug' => 'bienvenue-sur-mini-cms',
                'title' => 'Bienvenue sur Mini-CMS',
                'excerpt' => 'Présentation du projet fil rouge de l’atelier Laravel.',
                'author' => 'Slimi Maycem',
                'date' => '12 octobre 2026',
                'year' => 2026,
                'featured' => true,
                'body' => [
                    'Mini-CMS est le projet fil rouge de l’Atelier Framework Côté Serveur. Il accompagne chaque séance, de la première route jusqu’à la publication de l’API.',
                    'Au fil des semaines, le site évolue : routes nommées, composants Blade, base de données, tests automatisés et autorisations.',
                ],
            ],
            'comprendre-le-routage' => [
                'slug' => 'comprendre-le-routage',
                'title' => 'Comprendre le routage',
                'excerpt' => 'Comment Laravel associe une URL à une action de contrôleur.',
                'author' => 'Slimi Maycem',
                'date' => '19 octobre 2026',
                'year' => 2026,
                'featured' => false,
                'body' => [
                    'Une route associe une méthode HTTP et une URI à une méthode de contrôleur. Les contraintes whereNumber et where filtrent la requête avant l’appel du contrôleur.',
                    'Les routes nommées permettent de générer les URL avec route() plutôt que de les écrire en dur dans les vues.',
                ],
            ],
            'les-composants-blade' => [
                'slug' => 'les-composants-blade',
                'title' => 'Les composants Blade',
                'excerpt' => 'Réutiliser le même HTML grâce aux composants anonymes.',
                'author' => 'Slimi Maycem',
                'date' => '26 octobre 2026',
                'year' => 2026,
                'featured' => false,
                'body' => [
                    'Les composants anonymes stockés dans resources/views/components sont appelés avec la syntaxe x-nom-du-composant. Les props déclarent les données attendues.',
                    'Le slot reçoit le contenu entre les balises. Les attributs sont transmis avec $attributes->class() et les props avec le préfixe deux-points.',
                ],
            ],
            'preparer-la-suite' => [
                'slug' => 'preparer-la-suite',
                'title' => 'Préparer la suite',
                'excerpt' => 'Du tableau PHP provisoire à une vraie base de données.',
                'author' => 'Slimi Maycem',
                'date' => '15 novembre 2025',
                'year' => 2025,
                'featured' => false,
                'body' => [
                    'Le tableau PHP permet de se concentrer sur les vues et les routes. Il sera remplacé par un modèle Eloquent et une migration dès la séance 05.',
                    'Cette étape intermédiaire rend visible la séparation entre le contrôleur, qui prépare les données, et la vue, qui les affiche.',
                ],
            ],
        ];
    }

    public function index(): View
    {
        return view('posts.index', [
            'heading' => 'Tous les articles',
            'posts' => $this->posts(),
        ]);
    }

    public function archive(string $year): View
    {
        $posts = array_filter(
            $this->posts(),
            fn (array $post) => $post['year'] === (int) $year
        );

        return view('posts.index', [
            'heading' => 'Articles de '.$year,
            'posts' => $posts,
        ]);
    }

    public function show(string $slug): View
    {
        $posts = $this->posts();

        if (! array_key_exists($slug, $posts)) {
            abort(404);
        }

        return view('posts.show', [
            'post' => $posts[$slug],
        ]);
    }
}
