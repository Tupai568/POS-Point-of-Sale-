<?php

namespace App\View\Components\User;

use Closure;
use App\Models\User;
use Illuminate\View\Component;
use Illuminate\Contracts\View\View;

class FormUser extends Component
{
    /**
     * Create a new component instance.
     */

    public $id, $email, $name;
    public function __construct($id = null)
    {
        if ($id) {
            $users = User::find($id);
            $this->id = $users->id;
            $this->email = $users->email;
            $this->name = $users->name;
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.user.form-user');
    }
}
