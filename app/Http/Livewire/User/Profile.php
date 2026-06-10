<?php

namespace App\Http\Livewire\User;

use App\Models\District;
use App\Models\User;
use App\Traits\ActionTrait;
use App\Traits\FilamentTrait;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Livewire\Component;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;

class Profile extends Component implements HasForms
{
  use ActionTrait, FilamentTrait, InteractsWithForms, LivewireAlert;

  public $data; 
  private $user;

  public function mount(){
    $this->fill([
      'formTitle' => '|Profile',
      'model_type' =>  User::class,
      'perm_prefix' => false,
      'view' => 'filament-form-small',
      "backTitle" => null
    ]);

    $this->user = Auth::user();

    $this->form->fill();

    $this->form_fill(array_merge([
        "reg_state" => "",
        "reg_district" => "",
        "oper_state" => "",
        "oper_district" => "",
      ], $this->user->toArray())
    );

  }

  public function form_fill(?array $state = null)
  {
    $livewire = $this->form->getLivewire();

    $statePath = $this->form->getStatePath();

    foreach ($state as $key => $value) {
      data_set($livewire, ($statePath ? $statePath.'.' : '').$key, $value);
    }
    
  }

  protected function getFormSchema(): array 
  {
    return [

      Grid::make('2')->schema([

         Select::make('applicant_type')
            ->label(__('profile.applicant_type'))
            ->required()
            ->reactive()
            ->options([
                'Student' => 'Student',
                'Innovator' => 'Innovator',
                'Institution' => 'Institution',
            ])
            ->searchable(),

         TextInput::make('institution_name')
            ->label(__('profile.institution_name'))
            ->hidden(fn ($get) => !in_array($get('applicant_type'), ['Student', 'Institution']))
            ->required(fn ($get) => in_array($get('applicant_type'), ['Student', 'Institution'])),

         Select::make('district')
            ->label(__('profile.district'))
            ->required()
            ->options([
                'Thiruvananthapuram' => 'Thiruvananthapuram',
                'Kollam' => 'Kollam',
                'Pathanamthitta' => 'Pathanamthitta',
                'Alappuzha' => 'Alappuzha',
                'Kottayam' => 'Kottayam',
                'Idukki' => 'Idukki',
                'Ernakulam' => 'Ernakulam',
                'Thrissur' => 'Thrissur',
                'Palakkad' => 'Palakkad',
                'Malappuram' => 'Malappuram',
                'Kozhikode' => 'Kozhikode',
                'Wayanad' => 'Wayanad',
                'Kannur' => 'Kannur',
                'Kasaragod' => 'Kasaragod',
            ])
            ->searchable(),

      ]),
      Grid::make('2')->schema([
        TextInput::make('uid')->label(__('profile.uid'))->disabled()->hidden(function(callable $get){
          return !$get('uid');
        }),
        TextInput::make('startup_name')->label(__('profile.startup_name'))->disabled(function(callable $get){
          return $get('uid');
        }),
      ]),
      Grid::make('2')->schema([
        TextInput::make('name')->label(__('profile.name'))->required(),
        TextInput::make('phone')->label(__('profile.phone'))->numeric()->required(),
        Select::make('company_type')->label(__('profile.company_type'))->required()->reactive()
          ->options(function(callable $get){
             
            $opts = [
              __('profile.pvt_ltd') => __('profile.pvt_ltd'),
              __('profile.llp') => __('profile.llp'),
              __('profile.opc') => __('profile.opc'),
              
            ];

            if(!$get('uid')){
              $opts[__('profile.not_registered')] = __('profile.not_registered');
            }

            return $opts;
          })->afterStateUpdated(function(callable $set, callable $get){
            
            if($get('company_type') == __('profile.not_registered')){
              $set('team', null);
            }
            
          }),
        TextInput::make('year_of_registration')->label(__('profile.year_of_registration'))->type('date')
          ->hidden(function(callable $get){
            return $get('company_type') == __('profile.not_registered');
          })->required()->disabled(function(callable $get){
            return $get('uid');
          }),
      ]),
      Repeater::make('team')->label(__('profile.team'))->schema([
        Grid::make()->schema([
          TextInput::make('name')->required(),
          Select::make('category')->options([
            "Team Lead" => "Team Lead",
            "Team Member" => "Team Member",
          ])->required(),
          TextInput::make('email')->required(),
          TextInput::make('phone')->required()
        ])        
      ])->minItems(1)->defaultItems(1),
      
    ];
  }

  protected function getFormModel(){
    return $this->_generate_form_model();
  }

  protected function getFormStatePath(): string 
  {
      return 'data';
  } 

  public function saveAndStay(){
    $data = $this->form->getState();

    $user = Auth::user();
    //!uid
    if(!$user->uid){
      $user->startup_name = $data['startup_name'] ?? null;
      $user->year_of_registration = $data['year_of_registration'] ?? null;
    }

    $user->name = $data[ "name" ] ?? null;
    $user->phone = $data[ "phone" ] ?? null;
    $user->company_type = $data[ "company_type" ] ?? null;
    
    $user->applicant_type = $data['applicant_type'] ?? null;
    $user->institution_name = $data['institution_name'] ?? null;
    $user->district = $data['district'] ?? null;


    $user->team = $data['team'] ?? null;

    $user->profile_updated = true;
    
    $user->save();

    $this->flash('success', 'User Profile Saved', [], '/user/dashboard');
    
  }
}