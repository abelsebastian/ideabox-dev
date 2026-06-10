<?php

namespace App\Http\Livewire\Admin\Role;

use App\Models\Permission;
use App\Models\Role;
use App\Traits\ActionTrait;
use App\Traits\FilamentTrait;
use Filament\Forms\Components\BelongsToManyCheckboxList;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Illuminate\Validation\Rule;
use Livewire\Component;
class RoleForm extends Component implements HasForms
{
    use ActionTrait, FilamentTrait, InteractsWithForms;

    public function mount(?Role $model)
    {
        $this->fill([
            'formTitle' => trans('global.create').' | Role',
            'model_type' =>  Role::class,
            'perm_prefix' => "admin:roles:",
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
            Grid::make('3')
                ->schema([
                    TextInput::make('name')->required(),
                    TextInput::make('type')->required(),
                    TextInput::make('description')->required(),
                    BelongsToManyCheckboxList::make('permissions')->relationship('permissions', 'name')
                        ->required()->columnSpan(['md'=>3])->columns(4),
                ])
        ];
    }

    protected function getFormModel(){
        return $this->_generate_form_model();
    }

    public function saveAndStayResponse()
    {
        return redirect()->route('admin.roles.update', [$this->model->hid]);
    }

    public function saveAndGoBackResponse()
    {
        return redirect()->route('admin.roles');
    }
}
