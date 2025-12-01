@extends('admin.layouts.app')

@section('title')
    See All Courses | {{ $appname }}
@endsection

@section('content')
    <style>
        .user_image {
            width: 65px;
            height: 65px;
            border-radius: 50%;
        }

        .btn-warning {
            background: orange;
        }

        .btn-primary {
            background: #1cb7c7 !important;
        }
    </style>
    <div class="main-content">
        <div class="section__content section__content--p30">
            <div class="container-fluid">


                <div class="col-12 allAlerts">
                    @if (session()->has('alertMsg'))
                        <div class="alert text-center {{ session()->get('type') }} alert-dismissible fade show"
                            role="alert">
                            {{ session()->get('alertMsg') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>





                <div class="showAddNewPost mb-5">

                    <div class="add_posts_form">

                        <div class="row">
                            <div class="col">
                                <h2 class="mb-2 mb-md-4 text-center title">
                                    All FAQs
                                </h2>
                            </div>
                        </div>


                        <div class="overflow_auto">
                            <table class="table table-striped" id="usersList">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Faq Title</th>
                                        <th>Faq Details</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($all_faqs as $key => $item)
                                        <tr>
                                            <form action="/admin/update-faq" method="post">
                                                @csrf
                                                <td>{{ $key + 1 }}</td>
                                                <td>
                                                    <input type="hidden" name="faq_serial" value="{{ $item->sno }}">
                                                    <input type="text" class="form-control" name="faq_title" required
                                                        placeholder="Title" value="{{ $item->question }}">
                                                </td>
                                                <td>
                                                    <textarea name="faq_desc" id="" class="form-control" rows="2" placeholder="Description">{{ $item->answer }}</textarea>
                                                </td>
                                                <td>
                                                    <button class="btn btn-sm btn-dark px-3">
                                                        <i class="fa fa-pencil"></i>
                                                    </button>
                                                    <a href="/admin/remove-faq/{{ $item->sno }}"
                                                        class="btn btn-sm btn-danger">
                                                        <i class="fa fa-trash"></i>
                                                    </a>
                                                </td>
                                            </form>
                                        </tr>
                                    @empty
                                    @endforelse
                                    <tr>
                                    <tr>
                                        <form action="/admin/add-new-faq" method="post">
                                            @csrf
                                            <td>
                                                Add New
                                            </td>
                                            <td>
                                                <input type="text" class="form-control" name="faq_title" required
                                                    placeholder="Title" value="">
                                            </td>
                                            <td>
                                                <textarea name="faq_desc" id="" class="form-control" rows="2" placeholder="Description"></textarea>
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-success px-3">
                                                    Submit
                                                </button>
                                            </td>
                                        </form>
                                    </tr>
                                    </tr>
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>


            </div>
        </div>
    </div>




    <script>
        $(".courses").addClass("active");

        let table = new DataTable('#usersList');
    </script>
@endsection
