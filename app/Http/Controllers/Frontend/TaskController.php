<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Show the Task System page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Yaha pe aap data database se fetch kar sakte ho
        // Example: $tasks = Task::all();

        // Abhi simple view return kar raha hu
        return view('frontend.infixlmstheme.pages.tasksystem', [
            'title' => 'Task Management System',
            // 'tasks' => $tasks  // future ke liye
        ]);
    }
}
