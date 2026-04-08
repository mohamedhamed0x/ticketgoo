<div class="form-group py-1 col-md-12">
    <label for="name" class="form-label"> {{ __('Name') }}</label>
    {!! html()->text('name')->id('name')->class('form-control col')->attribute(disable_on_show())->placeholder(__('Name')) !!}
    {{ input_error($errors, 'name') }}
</div>


    @foreach(\App\Models\Admin::GROUPS as $group)
        <div class="form-group py-1 col-md-4 {{hidden_on_show()}}">
            <label for="group_{{$group}}"> {{__($group)}} </label>
{{--            @dd($role->permissions()->pluck('name'))--}}
            {{ html()->multiselect('permissions[]',
                    \App\Models\Permission::where('group', $group)->get()->pluck('name_translated', 'name'),$role ? $role->permissions()->pluck('name')->toArray() : []
                )->id("group_".$group)->class('form-control col select2')->attribute('multiple', 'multiple') }}

        </div>
    @endforeach







