<?php

namespace App\Http\Livewire\Admin\Kategori;

use App\Filter;
use Illuminate\Support\Str;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Kategori extends Component
{
    use WithPagination, WithFileUploads;
    protected $paginationTheme = 'bootstrap', $queryString = ['search'];
    public $perPage = 10, $type, $category, $search, $preview, $foto;

    protected $messages = [
        'category.required' => 'Isi Kolom Kategori !',
    ];

    public function mount($type)
    {
        if (auth()->user()->role == 'Superuser') {
            if ($type == 'data' || $type == 'tambah') {

                $this->type = $type;
            } elseif (is_numeric($type)) {

                $this->type = $type;

                $data = Filter::find($this->type);
                $this->category = $data['category'];
            } else {

                return abort(404);
            }
        } else {

            return abort(404);
        }
    }

    public function resetInputFields()
    {
        $this->category = '';
    }

    public function close()
    {
        $this->resetInputFields();
    }

    public function type($get)
    {
        $this->type = $get;
    }

    public function store()
    {
        $this->validate([
            'category' => 'required',
        ]);

        Filter::create([
            'category'  => $this->category,
            'slug'      => Str::slug($this->category)
        ]);

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kategori Telah Ditambahkan !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function update()
    {
        $this->validate([
            'category' => 'required',
        ]);

        $update = Filter::find($this->type);

        $update->category = $this->category;
        $update->save();

        $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kategori Telah Diedit !"]);

        $this->resetInputFields();
        $this->emit('Popup');
        $this->type = 'data';
    }

    public function delete($id)
    {
        if ($id) {
            $data = Filter::find($id);
            $data->delete();

            $this->dispatchBrowserEvent('alert', ['timer' => 3000, 'type' => 'success', 'message' => "Kategori Telah Dihapus !"]);
        }
    }

    public function render()
    {
        return view(
            'livewire.admin.kategori.kategori',
            [
                'features' => Filter::search($this->search)
                    ->orderBy('id', 'desc')
                    ->paginate($this->perPage),
            ]
        )
            ->extends('layouts.admin.app')
            ->section('content');
    }
}
