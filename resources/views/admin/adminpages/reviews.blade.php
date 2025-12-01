@extends('admin.layouts.app')

@section('title')
    See All Reviews | {{ $appname }}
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
                                    Reviews
                                </h2>
                            </div>
                        </div>


                        <div class="overflow_auto">
                            <table class="table table-striped" id="usersList">
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">User Image</th>
                                        <th scope="col">User Name</th>
                                        <th scope="col">Reviewer Image</th>
                                        <th scope="col">Reviewer Name</th>
                                        <th scope="col">Booking ID</th>
                                        <th scope="col">Rating</th>
                                        <th scope="col">Badge</th>
                                        <th scope="col">Review</th>
                                        <th scope="col">Remove Review</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($reviews_data as $key => $item)
                                        <tr>
                                            @csrf

                                            <td>
                                                {{ $key + 1 }}
                                            </td>

                                            @forelse ($users_data as $user)
                                                @if ($user->id_check == $item->user_id)
                                                    <td>
                                                        <img src="{{ $user->user_image }}" alt="No Image"
                                                            class="user_image my-2">
                                                    </td>

                                                    <td>
                                                        {{ $user->fname }} {{ $user->lname }}
                                                    </td>
                                                @endif
                                            @empty
                                            @endforelse



                                            @forelse ($users_data as $user)
                                                @if ($user->id_check == $item->review_by)
                                                    <td>
                                                        <img src="{{ $user->user_image }}" alt="No Image"
                                                            class="user_image my-2">
                                                    </td>
                                                    <td>
                                                        {{ $user->fname }} {{ $user->lname }}
                                                    </td>
                                                @endif
                                            @empty
                                            @endforelse



                                            <td>
                                                {{ $item->booking_id }}
                                            </td>

                                            <td>
                                                <center>
                                                    {{ $item->tot_rating }} <i class="fa fa-star text-warning"></i>
                                                </center>
                                            </td>

                                            <td>
                                                {{ $item->badge_type }}
                                            </td>

                                            <td>
                                                {{ $item->feedback }}
                                            </td>

                                            <td>
                                                <a href="/admin/remove-review/{{ $item->sno }}"
                                                    class="btn px-3 btn-danger btn-sm">Remove</a>
                                            </td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                            </table>
                        </div>


                    </div>
                </div>


            </div>
        </div>
    </div>




    <script>
        $(".reviews").addClass("active");

        let table = new DataTable('#usersList');
    </script>
@endsection
