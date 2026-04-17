<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Post;
use App\Entity\Comment;
use App\Entity\Category;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $users = [];

        for ($i = 1; $i <= 5; $i++) {
            $user = new User();
            $user->setEmail("user$i@test.com");
            $user->setFirstName("User$i");
            $user->setLastName("Test");
            $user->setRoles(['ROLE_USER']);
            $user->setPassword(
                $this->hasher->hashPassword($user, 'password')
            );

            $manager->persist($user);
            $users[] = $user;
        }

        $admin = new User();
        $admin->setEmail('admin@test.com');
        $admin->setFirstName('Admin');
        $admin->setLastName('Root');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword(
            $this->hasher->hashPassword($admin, 'admin123')
        );
        $manager->persist($admin);

        $categories = [];
        $names = ['Tech', 'Sport', 'Business', 'Gaming', 'Science'];
        foreach ($names as $name) {
            $category = new Category();
            $category->setName($name);
            $category->setDescription("Catégorie $name");

            $manager->persist($category);
            $categories[] = $category;
        }

        $posts = [];
        for ($i = 1; $i <= 5; $i++) {
            $post = new Post();
            $post->setTitle("Post $i");
            $post->setContent("Contenu du post numéro $i");
            $post->setCategory($categories[array_rand($categories)]);
            $post->setAuthor($admin);
            $post->setPublishedAt(new \DateTimeImmutable());

            // 🔥 IMAGE URL
            $post->setPicture("https://picsum.photos/800/400?random=$i");

            $manager->persist($post);
            $posts[] = $post;
        }
        for ($i = 1; $i <= 5; $i++) {
            $comment = new Comment();
            $comment->setContent("Commentaire $i trop cool !");
            $comment->setCreatedAt(new \DateTimeImmutable());
            $comment->setStatus('approved');

            // utilisateur random
            $comment->setAuthor($users[array_rand($users)]);

            // post random
            $comment->setPost($posts[array_rand($posts)]);

            $manager->persist($comment);
        }
        $manager->flush();
    }
}