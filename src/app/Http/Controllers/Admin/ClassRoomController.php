<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ClassRoomService;
use Illuminate\Http\Request;

class ClassRoomController extends Controller
{
    protected $service;

    public function __construct(ClassRoomService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $classes = $this->service->getAllClasses();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $this->service->createClass($request->only('name','description'));

        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully!');
    }
}
