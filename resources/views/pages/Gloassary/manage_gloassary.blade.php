@extends('master-layout')
@section('page-content')
    <div class="page-content">
        <div class="container-fluid">
            <!-- start page title -->
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Manage Gloassary</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active"> Gloassary</li>
                            </ol>
                        </div>

                    </div>
                </div>
            </div>

            {{-- <div class="description">
                <h5>Decode Neurodiversity Jargon
                </h5>
                <p>
                    Navigating the world of autism and neurodiversity can feel overwhelming, especially with so many unfamiliar terms. This page breaks down complex words and professional jargon into simple, parent-friendly language — so you can focus on what truly matters: understanding and supporting your child with confidence.

                </p>

            </div> --}}
            <div class="row mt-4">
                <div class="table-responsive table-card scrollbar-list3">
                    <table class="table table-nowrap mb-0  ">
                        <thead class="table-light">
                            <tr>

                                <th scope="col">Alphabet</th>
                                <th scope="col">Term</th>
                                <th scope="col">Upload Date</th>
                                <th scope="col">Upload By</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>

                        <tbody class="">


                            <tr>
                                <td>
                                    A
                                </td>
                                <td><a href="#" class="fw-semibold">Account</a></td>
                                <td>07 Oct, 2021</td>
                                <td>William Elmore</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    B
                                </td>
                                <td><a href="#" class="fw-semibold">BajEFNO</a></td>
                                <td>07 Oct, 2021</td>
                                <td>Georgie Winters</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    C
                                </td>
                                <td><a href="#" class="fw-semibold">Clnefqf</a></td>
                                <td>06 Oct, 2021</td>
                                <td>Whitney Meier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    D
                                </td>
                                <td><a href="#" class="fw-semibold">Dlanf</a></td>
                                <td>05 Oct, 2021</td>
                                <td>Justin Maier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    A
                                </td>
                                <td><a href="#" class="fw-semibold">Account</a></td>
                                <td>07 Oct, 2021</td>
                                <td>William Elmore</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    B
                                </td>
                                <td><a href="#" class="fw-semibold">BajEFNO</a></td>
                                <td>07 Oct, 2021</td>
                                <td>Georgie Winters</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    C
                                </td>
                                <td><a href="#" class="fw-semibold">Clnefqf</a></td>
                                <td>06 Oct, 2021</td>
                                <td>Whitney Meier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    D
                                </td>
                                <td><a href="#" class="fw-semibold">Dlanf</a></td>
                                <td>05 Oct, 2021</td>
                                <td>Justin Maier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    A
                                </td>
                                <td><a href="#" class="fw-semibold">Account</a></td>
                                <td>07 Oct, 2021</td>
                                <td>William Elmore</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    B
                                </td>
                                <td><a href="#" class="fw-semibold">BajEFNO</a></td>
                                <td>07 Oct, 2021</td>
                                <td>Georgie Winters</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    C
                                </td>
                                <td><a href="#" class="fw-semibold">Clnefqf</a></td>
                                <td>06 Oct, 2021</td>
                                <td>Whitney Meier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    D
                                </td>
                                <td><a href="#" class="fw-semibold">Dlanf</a></td>
                                <td>05 Oct, 2021</td>
                                <td>Justin Maier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    A
                                </td>
                                <td><a href="#" class="fw-semibold">Account</a></td>
                                <td>07 Oct, 2021</td>
                                <td>William Elmore</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    B
                                </td>
                                <td><a href="#" class="fw-semibold">BajEFNO</a></td>
                                <td>07 Oct, 2021</td>
                                <td>Georgie Winters</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    C
                                </td>
                                <td><a href="#" class="fw-semibold">Clnefqf</a></td>
                                <td>06 Oct, 2021</td>
                                <td>Whitney Meier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    D
                                </td>
                                <td><a href="#" class="fw-semibold">Dlanf</a></td>
                                <td>05 Oct, 2021</td>
                                <td>Justin Maier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    A
                                </td>
                                <td><a href="#" class="fw-semibold">Account</a></td>
                                <td>07 Oct, 2021</td>
                                <td>William Elmore</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    B
                                </td>
                                <td><a href="#" class="fw-semibold">BajEFNO</a></td>
                                <td>07 Oct, 2021</td>
                                <td>Georgie Winters</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    C
                                </td>
                                <td><a href="#" class="fw-semibold">Clnefqf</a></td>
                                <td>06 Oct, 2021</td>
                                <td>Whitney Meier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    D
                                </td>
                                <td><a href="#" class="fw-semibold">Dlanf</a></td>
                                <td>05 Oct, 2021</td>
                                <td>Justin Maier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    A
                                </td>
                                <td><a href="#" class="fw-semibold">Account</a></td>
                                <td>07 Oct, 2021</td>
                                <td>William Elmore</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    B
                                </td>
                                <td><a href="#" class="fw-semibold">BajEFNO</a></td>
                                <td>07 Oct, 2021</td>
                                <td>Georgie Winters</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    C
                                </td>
                                <td><a href="#" class="fw-semibold">Clnefqf</a></td>
                                <td>06 Oct, 2021</td>
                                <td>Whitney Meier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    D
                                </td>
                                <td><a href="#" class="fw-semibold">Dlanf</a></td>
                                <td>05 Oct, 2021</td>
                                <td>Justin Maier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    A
                                </td>
                                <td><a href="#" class="fw-semibold">Account</a></td>
                                <td>07 Oct, 2021</td>
                                <td>William Elmore</td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    B
                                </td>
                                <td><a href="#" class="fw-semibold">BajEFNO</a></td>
                                <td>07 Oct, 2021</td>
                                <td>Georgie Winters</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    C
                                </td>
                                <td><a href="#" class="fw-semibold">Clnefqf</a></td>
                                <td>06 Oct, 2021</td>
                                <td>Whitney Meier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>
                                    D
                                </td>
                                <td><a href="#" class="fw-semibold">Dlanf</a></td>
                                <td>05 Oct, 2021</td>
                                <td>Justin Maier</td>

                                <td>
                                    <button type="button" class="btn btn-sm btn-light">View</button>
                                    <button type="button" class="btn btn-sm btn-light">Edit</button>
                                    <button type="button" class="btn btn-sm btn-light">Delete</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
