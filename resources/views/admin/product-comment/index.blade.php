@extends('layouts.admin.master')

@section('title', 'لیست نظرات کاربران')

@section('content')
    <div class="card">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="card-header">@yield('title')</h5>
        </div>

        <div class="table-responsive text-nowrap">
            @if (count($comments ?? []))
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>کاربر</th>
                            <th>محصول</th>
                            <th>امتیاز</th>
                            <th>زمان انتشار</th>
                            <th>وضعیت نظر</th>
                            <th>عملیات</th>
                        </tr>
                    </thead>
                    <tbody class="table-border-bottom-0">
                        @foreach ($comments as $comment)
                            <tr>
                                <td>{{ $comment->id }}</td>
                                <td>{{ @$comment->user->name ?? '---' }}</td>
                                <td>
                                    @if (@$comment->base_product->products()->first())
                                    <a href="{{ route("product.show",@$comment->base_product->products()->first()->id) }}">
                                    @endif
                                    {{ $comment->base_product->title ?? '---' }}
                                    @if (@$comment->base_product->products()->first())
                                    </a>
                                    @endif
                                </td>
                                <td>
                                    @if ($comment->rate)
                                        {{ $comment->rate }}
                                        <i class="bx bxs-star text-warning"></i>
                                    @endif
                                </td>
                                <td>
                                    {{ $comment->relative_created_at }}
                                </td>
                                <td>
                                    <span class="badge bg-{{ $comment->status == 'approved' ? 'primary' : ($comment->status == 'rejected' ? 'danger' : 'warning') }}">
                                        {{ $comment->status_label }}
                                    </span>
                                </td>
                                <td class="d-flex gap-2">

                                    <button class="btn btn-secondary" data-bs-toggle="modal"
                                        data-bs-target="#pasokhModal{{ $comment->id }}">
                                        پاسخ دادن
                                    </button>
                                    <form class="modal fade"
                                        action="{{ route('admin.product-comment.reply', $comment->id) }}" method="POST"
                                        id="pasokhModal{{ $comment->id }}" tabindex="-1">
                                        @csrf
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                                    <p class="modal-name text-dark m-0" id="exampleModalLabel">مشاهده نظر
                                                        {{ @$comment->user->name }}</p>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                        aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p class=""><span class="fw-bold text-dark">نظر کاربر : </span>
                                                        {{ $comment->comment }}</p>
                                                    <textarea name="reply" rows="3" class="form-control" placeholder="پاسخ...">{{ $comment->reply }}</textarea>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">ثبت پاسخ</button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <button class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#showModal{{ $comment->id }}">
                                    مشاهده نظر
                                </button>
                                <form action="{{ route('admin.product-comment.updateStatus', $comment->id) }}" method="POST" class="modal fade" id="showModal{{ $comment->id }}" tabindex="-1">
                                    @csrf
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header d-flex justify-content-between p-6 border-bottom">
                                                <p class="modal-name text-dark m-0" id="exampleModalLabel">مشاهده نظر
                                                    {{ @$comment->user->name }}</p>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                {{ $comment->comment }}
                                            </div>
                                            <div class="modal-footer d-flex justify-content-between gap-2">
                                                <button name="status" value="rejected" type="submit" class="btn btn-danger m-0 col">پنهان کردن</button>
                                                <button name="status" value="approved" type="submit" class="btn btn-success m-0 col">نمایش دادن</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="m-auto max-content text-center pb-6 mb-5 mt-4">
                    <img src="{{ asset('admin/img/empty-list.png') }}" width="300px" alt="">
                    <p class="color-description text-center">نظری یافت نشد!</p>
                </div>
            @endif
        </div>

        @if ($comments->hasPages())
            <div class="d-flex justify-content-center mt-5 mb-3">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
@endsection
