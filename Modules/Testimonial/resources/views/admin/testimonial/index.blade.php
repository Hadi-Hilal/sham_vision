{{-- @extends('admin-layout') --}}

@section('title' , __('Testimonials'))

@section('toolbar')
    @php
        $breadcrumbItems = [
            ['label' => 'Dashboard', 'url' => route('admin.dashboard.index')],
            ['label' => 'Testimonials'],
        ];
    @endphp
    <x-admin.breadcrumb :pageTitle="__('Testimonials')" :breadcrumbItems="$breadcrumbItems"/>
    <div class="d-flex align-items-center gap-2 gap-lg-3">
        <a class="btn btn-sm fw-bold  btn-primary" href="{{route('admin.testimonials.create')}}">
            {{__('Add New Testimonial')}} <i class="bi bi-plus-lg mx-1"></i>
        </a>
    </div>
@endsection
@section('js')
@endsection
<x-admin-layout>
    <x-admin.table :model="$model" search="Search In Testimonials" :form-url="route('admin.testimonials.deleteMulti')">
        <thead>
        <tr class="text-start text-muted fw-bold fs-7 gs-0">
            <th class="w-10px pe-2" data-orderable="false">
                <div class="form-check form-check-sm form-check-custom form-check-solid me-3">
                    <input class="form-check-input" type="checkbox" data-kt-check="true"
                           data-kt-check-target="#dataTable .form-check-input" value="1"/>
                </div>
            </th>
            <th class="min-w-100px">{{__('Avatar')}}</th>
            <th class="min-w-100px">{{__('Name')}}</th>
            <th class="min-w-100px">{{__('Position')}}</th>
            <th class="min-w-100px">{{__('Url')}}</th>
            <th class="min-w-100px">{{__('Quote')}}</th>
            <th class="min-w-100px">{{__('Published')}}</th>
            <th class="min-w-100px">{{__('Created At')}}</th>
            <th class="min-w-100px text-end rounded-end"></th>
        </tr>
        </thead>
        <tbody class="text-gray-600 fw-semibold">
        @foreach($model as $testimonial)
            <tr>
                <td>
                    <div class="form-check form-check-sm form-check-custom form-check-solid">
                        <input class="form-check-input" type="checkbox" name="ids[]" value="{{$testimonial->id}}"/>
                    </div>
                </td>
                <td>
                    <div class="d-flex align-items-center">
                        <a href="{{$testimonial->avatar_link}}" target="_blank" >
                            <img src="{{$testimonial->avatar_link}}" alt="{{$testimonial->name}}" class="img-fluid h-75px"/>
                        </a>
                    </div>
                </td>
                <td>{{$testimonial->name}}</td>
                <td>{{$testimonial->position}}</td>
                <td><a href="{{$testimonial->url}}" target="_blank">{{$testimonial->url}}</a></td>
                <td>{{$testimonial->quote}}</td>
                <td>
                    <span class="badge badge-light-{{$testimonial->published ? 'success' : 'warning'}} fs-7 fw-bold">{{$testimonial->published ? __('Published') : __('Archived')}}</span>
                </td>
                <td>{{$testimonial->created_at->diffForHumans() }}</td>
                <td>
                    <a href="{{route('admin.testimonials.edit' , $testimonial->id)}}"
                       class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                        <i class="ki-duotone ki-message-edit fs-1">
                            <span class="path1"></span>
                            <span class="path2"></span>
                        </i>
                    </a>
                </td>
            </tr>
        @endforeach
        </tbody>
    </x-admin.table>
</x-admin-layout>
