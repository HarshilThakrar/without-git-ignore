<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
    public function readSomeTasks()
    {
        $tasks = Task::latest()->take(5)->get(); // Get latest 5 tasks
        return view('frontend.infixlmstheme.pages.tasks-list', compact('tasks'));
    }
}
