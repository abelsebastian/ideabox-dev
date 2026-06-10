<?php

namespace App\Http\Livewire\Admin\User;

use App\Models\User;
use App\Traits\ActionTrait;
use App\Traits\FilamentTrait;
use Filament\Forms\Components\BelongsToSelect;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;

class UserForm extends Component implements HasForms
{
    use ActionTrait, FilamentTrait, InteractsWithForms;

    public function mount(?User $model)
    {
        $this->fill([
            'formTitle' => trans('global.create').' | User',
            'model_type' =>  User::class,
            'perm_prefix' => "admin:users:",
        ]);

        $this->mount_form($model);
        
        $this->actions = [
            [
                "label" => "Back",
                "perms" => "view",
                "icon" => "back",
                "action" => "saveAndGoBackResponse",
                "class" => "bg-yellow-400 text-white"
            ],
        ];

    }

    protected function getFormSchema(): array 
    {
        return [
            Grid::make()
                ->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('email')->required()->email()->unique(ignorable: $this->model),
                    TextInput::make('phone')->nullable()->numeric(),
                    BelongsToSelect::make('role_id')->required()->relationship('role', 'name')->searchable(),
                ])
        ];
    }

    protected function getFormModel(){
        return $this->_generate_form_model();
    }

    public function saveAndStayResponse()
    {
        return redirect()->route('admin.users.update', [$this->model->hid]);
    }

    public function saveAndGoBackResponse()
    {
        return redirect()->route('admin.users');
    }

}
