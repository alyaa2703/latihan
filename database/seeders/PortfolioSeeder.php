<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo user if not exists
        $user = User::first();
        if (!$user) {
            $user = User::create([
                'name' => 'John Developer',
                'email' => 'john@example.com',
                'password' => bcrypt('password123'),
            ]);
        }

        // Create profile if not exists
        if (!$user->profile) {
            Profile::create([
                'user_id' => $user->id,
                'bio' => 'Full Stack Web Developer passionate about creating beautiful and functional websites',
                'title' => 'Full Stack Developer',
                'location' => 'Jakarta, Indonesia',
                'phone' => '+62 123 456 7890',
                'website' => 'https://johndeveloper.com',
                'about' => 'I am a passionate full-stack developer with 3+ years of experience in web development. I love building responsive and user-friendly applications using modern technologies. My expertise includes Laravel, Vue.js, React, and TailwindCSS.'
            ]);
        }

        // Create Frontend Skills
        Skill::firstOrCreate(['name' => 'Vue.js'], [
            'category' => 'Frontend',
            'level' => 90,
            'description' => 'Advanced proficiency in Vue.js with Composition API'
        ]);

        Skill::firstOrCreate(['name' => 'React'], [
            'category' => 'Frontend',
            'level' => 85,
            'description' => 'Strong experience with React hooks and state management'
        ]);

        Skill::firstOrCreate(['name' => 'TailwindCSS'], [
            'category' => 'Frontend',
            'level' => 92,
            'description' => 'Expert in TailwindCSS for responsive design'
        ]);

        Skill::firstOrCreate(['name' => 'JavaScript'], [
            'category' => 'Frontend',
            'level' => 88,
            'description' => 'Proficient in vanilla JavaScript and ES6+'
        ]);

        // Create Backend Skills
        Skill::firstOrCreate(['name' => 'Laravel'], [
            'category' => 'Backend',
            'level' => 95,
            'description' => 'Expert in Laravel framework, Eloquent ORM, and API development'
        ]);

        Skill::firstOrCreate(['name' => 'PHP'], [
            'category' => 'Backend',
            'level' => 93,
            'description' => 'Advanced PHP programming and OOP concepts'
        ]);

        Skill::firstOrCreate(['name' => 'REST API'], [
            'category' => 'Backend',
            'level' => 90,
            'description' => 'Experience building scalable REST APIs'
        ]);

        // Create Database Skills
        Skill::firstOrCreate(['name' => 'MySQL'], [
            'category' => 'Database',
            'level' => 88,
            'description' => 'Strong knowledge of MySQL database design and optimization'
        ]);

        Skill::firstOrCreate(['name' => 'PostgreSQL'], [
            'category' => 'Database',
            'level' => 80,
            'description' => 'Experience with PostgreSQL for complex queries'
        ]);

        // Create Projects
        Project::firstOrCreate(['title' => 'E-Commerce Platform'], [
            'description' => 'A full-featured e-commerce platform built with Laravel and Vue.js. Includes product management, shopping cart, payment integration with Stripe, and admin dashboard.',
            'category' => 'Web Development',
            'url' => 'https://example-ecommerce.com',
            'github_url' => 'https://github.com/johndeveloper/ecommerce',
            'completed_at' => now()->subMonths(6),
            'image' => $this->createPlaceholder('E-Commerce Platform', '#FF6B6B')
        ]);

        Project::firstOrCreate(['title' => 'Task Management App'], [
            'description' => 'A collaborative task management application with real-time updates. Features include task creation, team collaboration, comments, and file uploads.',
            'category' => 'Web Application',
            'url' => 'https://example-tasks.com',
            'github_url' => 'https://github.com/johndeveloper/task-app',
            'completed_at' => now()->subMonths(3),
            'image' => $this->createPlaceholder('Task Management App', '#4ECDC4')
        ]);

        Project::firstOrCreate(['title' => 'Portfolio Website'], [
            'description' => 'My personal portfolio website showcasing my projects and skills. Built with Laravel and TailwindCSS with a modern design.',
            'category' => 'Web Design',
            'url' => 'https://johndeveloper.com',
            'github_url' => 'https://github.com/johndeveloper/portfolio',
            'completed_at' => now()->subMonth(),
            'image' => $this->createPlaceholder('Portfolio Website', '#45B7D1')
        ]);

        Project::firstOrCreate(['title' => 'Blog Platform'], [
            'description' => 'A modern blogging platform with markdown support, comments, and search functionality. Built with Laravel and React.',
            'category' => 'Web Development',
            'url' => 'https://example-blog.com',
            'github_url' => 'https://github.com/johndeveloper/blog',
            'completed_at' => now()->subMonths(4),
            'image' => $this->createPlaceholder('Blog Platform', '#F7DC6F')
        ]);
    }

    /**
     * Generate a placeholder SVG image and store it.
     */
    private function createPlaceholder($title, $color = '#3498DB')
    {
        $filename = 'projects/' . str_replace(' ', '-', strtolower($title)) . '.svg';
        $title_encoded = htmlspecialchars($title);
        
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="400" viewBox="0 0 800 400">
  <rect width="100%" height="100%" fill="$color" opacity="0.9"/>
  <rect width="100%" height="100%" fill="url(#grad)" opacity="0.3"/>
  <defs>
    <linearGradient id="grad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" style="stop-color:#fff;stop-opacity:0.1" />
      <stop offset="100%" style="stop-color:#000;stop-opacity:0.1" />
    </linearGradient>
  </defs>
  <text x="50%" y="50%" font-family="Arial, sans-serif" font-size="32" fill="white" text-anchor="middle" dominant-baseline="middle" font-weight="bold">
    $title_encoded
  </text>
</svg>
SVG;

        if (!Storage::disk('public')->exists('projects')) {
            Storage::disk('public')->makeDirectory('projects');
        }

        Storage::disk('public')->put($filename, $svg);
        return $filename;
    }
}