@extends('layouts.admin.master')

@section('title', 'درخواست های تماس')

@section('content')
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
        </div>

        <div class="table-responsive text-nowrap">
            @if (count($list ?? []))
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>نام و نام خانوادگی</th>
                            <th>شماره تلفن</th>
                            <th>زمان انتشار</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($list as $contact)
                            <tr>
                                <td>{{ $contact->id }}</td>
                                <td>{{ @$contact->name }}</td>
                                <td><a href="tel:{{ @$contact->mobile }}">{{ @$contact->mobile }}</a></td>
                                <td>
                                    {{ $contact->relative_created_at }}
                                </td>
                                <td class="d-flex gap-2">

                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                        data-bs-target="#seeModal{{ $contact->id }}">
                                        مشاهده
                                    </button>
                                    <div class="modal fade" id="seeModal{{ $contact->id }}" tabindex="-1">
                                        @csrf
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                                    <p class="modal-name text-dark m-0" id="exampleModalLabel">
                                                        {{ @$contact->name  }}</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class="m-0">{{ $contact->message }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @if (Auth::user()->hasRole('admin.contact.delete'))
                                    <a href="{{ route('admin.contact.delete', $contact->id) }}"
                                        onclick="confirmDelete('آیا از حذف درخواست اطمینان دارید ؟')"
                                        type="button" class="btn btn-icon btn-danger">
                                        <span class="icon-base bx bx-trash"></span>
                                    </a>
                                @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="m-auto max-content text-center pb-6 mb-5 mt-4">
                    <img src="{{ asset('admin/img/empty-list.png') }}" width="300px" alt="">
                    <p class="color-description text-center">چیزی یافت نشد!</p>
                </div>
            @endif
        </div>

        @if ($list->hasPages())
            <div class="d-flex justify-content-center mt-5 mb-3">
                {{ $list->links() }}
            </div>
        @endif
    </div>
@endsection
