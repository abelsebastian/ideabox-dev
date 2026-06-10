<div>
  <div class="p-8">
    <div class="container mx-auto bg-white shadow-md px-5 py-8">
      
      @foreach ($fields as $field)
          <x-fields.common :field="$field" :application="$application" />
      @endforeach
      
    </div>
  </div>
  
  
 

</div>