<?php
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Project;

// Get projects
$projects = Project::select('id', 'title', 'category', 'images')
    ->where('is_active', true)
    ->where('is_featured', true)
    ->orderBy('sort_order', 'asc')
    ->get();

echo "Total featured projects: " . $projects->count() . "\n";
echo "===========================================\n";

foreach($projects as $project) {
    echo "\nProject: " . $project->title . "\n";
    echo "Category: " . $project->category . "\n";
    echo "---\n";
}
