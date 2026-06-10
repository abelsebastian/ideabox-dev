@foreach($columns as $column)
    @if ($column->isVisible())
        @continue($columnSelect && ! $this->isColumnSelectEnabled($column))

        <x-livewire-tables::table.cell
            :class="method_exists($this, 'setTableDataClass') ? $this->setTableDataClass($column, $row) : ''"
            :id="method_exists($this, 'setTableDataId') ? $this->setTableDataId($column, $row) : ''"
            :customAttributes="method_exists($this, 'setTableDataAttributes') ? $this->setTableDataAttributes($column, $row) : []"
        >
            
            @if($column->text())
                <div class="inline-block w-1/3 font-bold md:hidden">
                    {{ $column->text() }}
                </div>
            @endif
            
            @if ($column->isHtml())
                {{ new \Illuminate\Support\HtmlString($column->formatted($row)) }}
            @else
                {{ $column->formatted($row) }}
            @endif
                
        </x-livewire-tables::table.cell>
    @endif
@endforeach

@if( method_exists($this, 'getActions') )
	@if($actions = $this->getActions())

		<x-livewire-tables::table.cell
				class="md:w-20 "
				style="padding: 0;"
			>

			<div class="relative flex items-center justify-end md:justify-center" x-data="{ dropdownOpen: false }">
				<button @click="dropdownOpen = !dropdownOpen" class="p-3 transition rounded-full hover:bg-gray-100">
					<svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 icon icon-tabler icon-tabler-dots-vertical" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
						<path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
						<circle cx="12" cy="12" r="1"></circle>
						<circle cx="12" cy="19" r="1"></circle>
						<circle cx="12" cy="5" r="1"></circle>
					</svg>
				</button>
				<div x-show="dropdownOpen" @click.away="dropdownOpen = false" class="absolute right-0 z-10 w-56 mt-2 origin-top-right bg-white rounded-md shadow-lg top-1/2 user-menu ring-1 ring-black ring-opacity-5 focus:outline-none" role="menu" aria-orientation="vertical" aria-labelledby="menu-button" tabindex="-1">
					<div class="py-1" role="none">
	
						@foreach ($actions as $action)
							
							<button wire:click="{{$action['action']}}('{{$row->hid}}')" class="flex items-center w-full px-4 py-2 text-sm text-left text-gray-700 hover:bg-gray-100" role="menuitem" tabindex="-1" id="menu-item-0">
								<x-dynamic-component :component="'tabler.'.$action['icon']" class="w-5 h-5 text-gray-600" ></x-dynamic-component>
								<span class="ml-3">
									{{$action['label']}}
								</span>
							</button>

						@endforeach
						
					</div>
				</div>
			</div>
			

			
			
		</x-livewire-tables::table.cell>

	@endif
@endif