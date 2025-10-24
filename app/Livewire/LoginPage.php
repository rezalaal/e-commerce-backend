<?php 

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Validate;

class LoginPage extends Component
{
    #[Validate('required|min:3')] 
    public $username;

    #[Validate('required|min:3')] 
    public $password;

    public function login()
    {
        $this->validate();

        $result = Auth::attempt(['email' => $this->username, 'password' => $this->password]);
        if(!$result) {
            $this->error("Wrong username or password");
            return;
        }

        Auth::login(Auth::user());

        return redirect()->to('/');
    }
    public function render()
    {
        return view('livewire.login-page');
    }
}
