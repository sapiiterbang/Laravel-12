<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('admin.layouts.main')]
class Index extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showModal = false;
    public bool $isEditing = false;
    public ?int $editingId = null;

    // Form fields
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $role = 'kasir';
    public string $password = '';
    public string $password_confirmation = '';
    public bool $is_active = true;

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $this->editingId,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,kasir',
            'is_active' => 'boolean',
        ];

        if (!$this->isEditing) {
            $rules['password'] = 'required|min:8|confirmed';
        } else {
            $rules['password'] = 'nullable|min:8|confirmed';
        }

        return $rules;
    }

    protected $messages = [
        'name.required' => 'Nama wajib diisi',
        'email.required' => 'Email wajib diisi',
        'email.email' => 'Format email tidak valid',
        'email.unique' => 'Email sudah digunakan',
        'password.required' => 'Password wajib diisi',
        'password.min' => 'Password minimal 8 karakter',
        'password.confirmed' => 'Konfirmasi password tidak cocok',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    private function generateKodeUser(): string
    {
        $prefix = 'USR';
        $latest = User::orderBy('id', 'desc')->first();
        $number = $latest ? $latest->id + 1 : 1;
        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->isEditing = false;
        $this->showModal = true;
    }

    public function openEditModal($id)
    {
        $user = User::findOrFail($id);
        
        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->phone = $user->phone ?? '';
        $this->role = $user->role ?? 'kasir';
        $this->is_active = $user->is_active ?? true;
        $this->password = '';
        $this->password_confirmation = '';
        
        $this->isEditing = true;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->editingId = null;
        $this->name = '';
        $this->email = '';
        $this->phone = '';
        $this->role = 'kasir';
        $this->password = '';
        $this->password_confirmation = '';
        $this->is_active = true;
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        try {
            if ($this->isEditing) {
                $user = User::findOrFail($this->editingId);
                $user->name = $this->name;
                $user->email = $this->email;
                $user->phone = $this->phone;
                $user->role = $this->role;
                $user->is_active = $this->is_active;
                
                if (!empty($this->password)) {
                    $user->password = Hash::make($this->password);
                }
                
                $user->save();
                session()->flash('success', 'User berhasil diperbarui!');
            } else {
                User::create([
                    'kode_user' => $this->generateKodeUser(),
                    'name' => $this->name,
                    'email' => $this->email,
                    'phone' => $this->phone,
                    'role' => $this->role,
                    'is_active' => $this->is_active,
                    'password' => Hash::make($this->password),
                ]);
                session()->flash('success', 'User berhasil ditambahkan!');
            }

            $this->closeModal();
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menyimpan user: ' . $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            // Prevent deleting self
            if (auth()->id() === $id) {
                session()->flash('error', 'Tidak dapat menghapus akun sendiri!');
                return;
            }

            User::findOrFail($id)->delete();
            session()->flash('success', 'User berhasil dihapus!');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus user: ' . $e->getMessage());
        }
    }

    public function toggleActive($id)
    {
        try {
            $user = User::findOrFail($id);
            $user->is_active = !$user->is_active;
            $user->save();
            session()->flash('success', 'Status user berhasil diubah!');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal mengubah status: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $users = User::when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('email', 'like', '%' . $this->search . '%')
                    ->orWhere('kode_user', 'like', '%' . $this->search . '%');
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin.users.index', [
            'users' => $users,
        ]);
    }
}
