@extends('frontend.layout.master_layout_user')
@section('main-content')
    <div class="row">
        <div class="col-12">
            <div class="d-flex align-items-center justify-content-between  mb-3">
                <h1 class="mb-0">Scheduler
                </h1>
                <div class=" ps-0">
                    <div class="page-info-rank  ">
                        <a href="{{ route('Index') }}" class=" text-decoration-none">Dashboard</a>
                        <a class=" text-decoration-none" href="#">Scheduler
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- <div class="row mb-3">
        <div class="col-xl-6 col-lg-6 col-sm-12 ps-0">
            <h5 class="mb-4 text-center">Category wise Schedule </h5>
            <div class="d-flex flex-column justify-content-evenly  gap-2">

                <div class="mb-1">
                    <p class="mb-0 fs-6">Completed</p>
                    <div class="progress he-10">
                        <div class="progress-bar" style="width: 100%;" role="progressbar" aria-valuenow="100"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <div class="mb-1">
                    <p class="mb-0 fs-6">In Progress</p>
                    <div class="progress he-10">
                        <div class="progress-bar" style="width: 93%;" role="progressbar" aria-valuenow="93"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
                <div class="mb-1">
                    <p class="mb-0 fs-6">Pending</p>
                    <div class="progress he-10">
                        <div class="progress-bar" style="width: 71%;" role="progressbar" aria-valuenow="71"
                            aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
               


            </div>
        </div>
        <div class="col-lg-6">

        </div>
    </div> --}}


    <div class="Publish-your-article d-flex justify-content-between align-items-center p-3 mt-3 bg-blue2 mb-3">
        <div class="publish-article">
            <h3 class="">Create Your Schedule</h3>
            <p class=" w-500">Share your Insights and Contribute while building your Personal
                Brand and Thought Leadership.</p>
        </div>
        <div class="default-btn cursor-pointer" data-bs-toggle="modal" data-bs-target="#CreateModal">
            <p>Create Schedule</p>
        </div>

    </div>


    <div class="calendar-container-scheduler shadow2">
        <div class="calendar-header">
            <div class=" d-flex justify-content-start align-items-center gap-2">
                <div>
                    <button class="default-btn py-2" onclick="changeMonth(-1)">← Prev</button>
                    <button class="default-btn py-2" onclick="changeMonth(1)">Next →</button>
                </div>
                <select id="viewSelector" class="d-block" onchange="renderCalendar()">
                    <option value="month">Month</option>
                    <option value="week">Week</option>
                    <option value="day">Day</option>
                </select>
            </div>
            <h3 id="month-year" class="mb-0"></h3>
            <div class="d-flex align-items-center">
                <div class="d-flex justify-content-end align-items-center  mb-3 ">

                    <button class="btn default-btn  py-2  schedule-list-btn " id="scheduleToggleBtn" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight">
                        <span class="left-arrow  me-2">←</span>
                        Schedule List
                        <span class="right-arrow d-none ms-2">→</span>
                    </button>
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight"
                        aria-labelledby="offcanvasRightLabel">
                        <div class="offcanvas-header">
                            <h3 id="offcanvasRightLabel">All Scheduled List</h3>
                            <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <div class="card">
                                <div class="card-body bg-light-blue">
                                    {{-- <div class="d-flex align-items-start justify-content-between gap-2 px-3">
                            <div class="schedule-time-heading ms-2">
                                <h4>Time</h4> 
                            </div>
                            <div class="schedule-event-heading">
                                <h4>Task</h4>
                            </div>
                            <div class="schedule-Status-heading">
                                <h4>Status</h4>
                            </div>
                             <div class="schedule-action-heading me-4">
                                <h4>Action</h4>
                            </div>
                        </div> --}}
                                    <div class="d-flex justify-content-between align-items-center mb-2">

                                        <div class="shadow2 bg-white rounded w-147 py-2 px-3">
                                            <p class="text-green w-600 fs-6">Completed -<span>22</span></p>
                                        </div>
                                        <div class="shadow2 bg-white rounded w-147 py-2 px-3">
                                            <p class="text-light-blue w-600 fs-6">In-progress -<span>20</span></p>
                                        </div>
                                        <div class="shadow2 bg-white rounded w-147 py-2 px-3">
                                            <p class="text-yellow w-600 fs-6">Pending -<span>12</span></p>
                                        </div>
                                        <div class="">

                                            <select id="viewSelector" class="d-block">
                                                <option value="month">All</option>
                                                <option value="day">Pending</option>
                                                <option value="day">In Progress</option>
                                                <option value="week">Completed</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="card border-0 ">
                                        <div class="card-body bg-light-blue p-0">

                                            <div
                                                class="d-flex bg-white shadow2 rounded align-items-center justify-content-between gap-2 mb-2 py-2 px-3 ">
                                                <div class="schedule-time ">
                                                    <p class="mb-0 fs-13 w-500 mb-1"><i
                                                            class="fa fa-calendar text-gray-400 me-1"></i>
                                                        26-may-2025
                                                    </p>
                                                    <p class="mb-0 fs-13 w-500 text-muted"><i
                                                            class="fa fa-clock-o text-gray-400 me-1"></i> 8:30 AM</p>
                                                </div>
                                                <div class="schedule-event">
                                                    <p class="mb-0 fs-13 w-500">Lorem ipsum dolor sit amet</p>
                                                </div>
                                                <div class="Schedule-status">
                                                    <p class="mb-0 fs-13 text-white completed">
                                                        completed
                                                    </p>
                                                </div>
                                                <div class="schedule-action">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault1">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault1">
                                                            In-progress
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault2">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault2">
                                                            Completed
                                                        </label>
                                                    </div>



                                                </div>
                                            </div>
                                            <div
                                                class="d-flex bg-white shadow2 rounded align-items-center justify-content-between gap-2 mb-2 py-2 px-3 ">
                                                <div class="schedule-time ">
                                                    <p class="mb-0 fs-13 w-500 mb-1"><i
                                                            class="fa fa-calendar text-gray-400 me-1"></i>
                                                        26-may-2025
                                                    </p>
                                                    <p class="mb-0 fs-13 w-500 text-muted"><i
                                                            class="fa fa-clock-o text-gray-400 me-1"></i> 8:30 AM</p>
                                                </div>
                                                <div class="schedule-event">
                                                    <p class="mb-0 fs-13 w-500">Lorem ipsum dolor sit amet</p>
                                                </div>
                                                <div class="Schedule-status">
                                                    <p class="mb-0 fs-13 text-white completed">
                                                        completed
                                                    </p>
                                                </div>
                                                <div class="schedule-action">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault1">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault1">
                                                            In-progress
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault2">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault2">
                                                            Completed
                                                        </label>
                                                    </div>



                                                </div>
                                            </div>
                                            <div
                                                class="d-flex bg-white shadow2 rounded align-items-center justify-content-between gap-2 mb-2 py-2 px-3 ">
                                                <div class="schedule-time ">
                                                    <p class="mb-0 fs-13 w-500 mb-1"><i
                                                            class="fa fa-calendar text-gray-400 me-1"></i>
                                                        26-may-2025
                                                    </p>
                                                    <p class="mb-0 fs-13 w-500 text-muted"><i
                                                            class="fa fa-clock-o text-gray-400 me-1"></i> 8:30 AM</p>
                                                </div>
                                                <div class="schedule-event">
                                                    <p class="mb-0 fs-13 w-500">Lorem ipsum dolor sit amet</p>
                                                </div>
                                                <div class="Schedule-status">
                                                    <p class="mb-0 fs-13 text-white in-progress">
                                                        In-progress
                                                    </p>
                                                </div>
                                                <div class="schedule-action">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault1">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault1">
                                                            In-progress
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault2">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault2">
                                                            Completed
                                                        </label>
                                                    </div>



                                                </div>
                                            </div>
                                            <div
                                                class="d-flex bg-white shadow2 rounded align-items-center justify-content-between gap-2 mb-2 py-2 px-3 ">
                                                <div class="schedule-time ">
                                                    <p class="mb-0 fs-13 w-500 mb-1"><i
                                                            class="fa fa-calendar text-gray-400 me-1"></i>
                                                        26-may-2025
                                                    </p>
                                                    <p class="mb-0 fs-13 w-500 text-muted"><i
                                                            class="fa fa-clock-o text-gray-400 me-1"></i> 8:30 AM</p>
                                                </div>
                                                <div class="schedule-event">
                                                    <p class="mb-0 fs-13 w-500">Lorem ipsum dolor sit amet</p>
                                                </div>
                                                <div class="Schedule-status">
                                                    <p class="mb-0 fs-13 text-white status-pending">
                                                        Pending
                                                    </p>
                                                </div>
                                                <div class="schedule-action">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault12">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault1">
                                                            In-progress
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault10">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault2">
                                                            Completed
                                                        </label>
                                                    </div>



                                                </div>
                                            </div>
                                            <div
                                                class="d-flex bg-white shadow2 rounded align-items-center justify-content-between gap-2 mb-2 py-2 px-3 ">
                                                <div class="schedule-time ">
                                                    <p class="mb-0 fs-13 w-500 mb-1"><i
                                                            class="fa fa-calendar text-gray-400 me-1"></i>
                                                        26-may-2025
                                                    </p>
                                                    <p class="mb-0 fs-13 w-500 text-muted"><i
                                                            class="fa fa-clock-o text-gray-400 me-1"></i> 8:30 AM</p>
                                                </div>
                                                <div class="schedule-event">
                                                    <p class="mb-0 fs-13 w-500">Lorem ipsum dolor sit amet</p>
                                                </div>
                                                <div class="Schedule-status">
                                                    <p class="mb-0 fs-13 text-white completed">
                                                        completed
                                                    </p>
                                                </div>
                                                <div class="schedule-action">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault1">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault1">
                                                            In-progress
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault2">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault2">
                                                            Completed
                                                        </label>
                                                    </div>



                                                </div>
                                            </div>
                                            <div
                                                class="d-flex bg-white shadow2 rounded align-items-center justify-content-between gap-2 mb-2 py-2 px-3 ">
                                                <div class="schedule-time ">
                                                    <p class="mb-0 fs-13 w-500 mb-1"><i
                                                            class="fa fa-calendar text-gray-400 me-1"></i>
                                                        26-may-2025
                                                    </p>
                                                    <p class="mb-0 fs-13 w-500 text-muted"><i
                                                            class="fa fa-clock-o text-gray-400 me-1"></i> 8:30 AM</p>
                                                </div>
                                                <div class="schedule-event">
                                                    <p class="mb-0 fs-13 w-500">Lorem ipsum dolor sit amet</p>
                                                </div>
                                                <div class="Schedule-status">
                                                    <p class="mb-0 fs-13 text-white completed">
                                                        completed
                                                    </p>
                                                </div>
                                                <div class="schedule-action">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault1">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault1">
                                                            In-progress
                                                        </label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio"
                                                            name="flexRadioDefault" id="flexRadioDefault2">
                                                        <label class="form-check-label fs-13 cursor-pointer"
                                                            for="flexRadioDefault2">
                                                            Completed
                                                        </label>
                                                    </div>



                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            
        </div>
        <div id="calendar"></div>
    </div>

    <div class="overlay-scheduler" id="overlay" onclick="closePopup()"></div>
    <div class="popup " id="popup">
        <div class="d-flex flex-column gap-3">

            <h3 id="popup-date"></h3>
            <input type="time" id="event-time" />
            <input type="text" id="event-name" placeholder="Event name" />

            <div class="status-group">
                <label>Event Status:</label>
                <div class="radio-options">
                    <div class="radio-option">
                        <input type="radio" id="status-pending" name="event-status" value="pending" checked />
                        <span>Pending</span>
                        <div class="status-indicator pending"></div>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="status-progress" name="event-status" value="in-progress" />
                        <span>In Progress</span>
                        <div class="status-indicator in-progress"></div>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="status-completed" name="event-status" value="completed" />
                        <span>Completed</span>
                        <div class="status-indicator completed"></div>
                    </div>
                </div>
            </div>

            <div class="repeat-group " style="margin-top: 10px;">
                <label class="d-block mb-2" for="repeat-type">Repeat Event:</label>
                <select id="repeat-type" class="d-block mb-2" onchange="toggleRepeatInputs()">
                    <option value="none">None</option>
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly (same weekday)</option>
                </select>

                <input type="number" id="repeat-count" placeholder="Repeat count" min="1"
                    style="display:none; margin-top: 5px;" />
            </div>


            <div class="edit-delete">
                <button class="default-btn" onclick="saveEvent()">Save</button>
                <button class="default-btn" id="delete-btn" onclick="deleteEvent()"
                    style="display:none; background:#dc3545;">Delete</button>
            </div>
        </div>

    </div>
    <div class="modal fade flip" id="CreateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-transparent">

                <div class="modal-body ">
                    <div class="popup d-block" id="popup2">
                        <h3 class="mb-0">Create Schedule </h3>
                        <div class="d-flex flex-column gap-3">

                            <h3 id="popup-date"></h3>
                            <div class="d-flex gap-2">
                                <div class="form-group w-50">

                                    <label for="date"> Date</label>
                                    <input type="date" id="event-date" />
                                </div>
                                <div class="form-group w-50">
                                    <label for="time">Time</label>
                                    <input type="time" id="event-time" />
                                </div>

                            </div>
                            <div class="form-group ">
                                <label for="Name">Schedule Title</label>

                                <input type="text" id="event-name" placeholder="Schedule title" />
                            </div>
                            <div class="status-group">
                                <label>Schedule Status:</label>
                                <div class="radio-options">
                                    <div class="radio-option">
                                        <input type="radio" id="status-pending" name="event-status" value="pending"
                                            checked />
                                        <span>Pending</span>
                                        <div class="status-indicator pending"></div>
                                    </div>
                                    <div class="radio-option">
                                        <input type="radio" id="status-progress" name="event-status"
                                            value="in-progress" />
                                        <span>In Progress</span>
                                        <div class="status-indicator in-progress"></div>
                                    </div>
                                    <div class="radio-option">
                                        <input type="radio" id="status-completed" name="event-status"
                                            value="completed" />
                                        <span>Completed</span>
                                        <div class="status-indicator completed"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="repeat-group " style="margin-top: 10px;">
                                <label class="d-block mb-2" for="repeat-type">Repeat Event:</label>
                                <select id="repeat-type" class="d-block mb-2" onchange="toggleRepeatInputs()">
                                    <option value="none">None</option>
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly (same weekday)</option>
                                </select>

                                <input type="number" id="repeat-count" placeholder="Repeat count" min="1"
                                    style="display:none; margin-top: 5px;" />
                            </div>


                            <div class="edit-delete">
                                <button class="default-btn" onclick="saveEvent()">Save</button>
                                <button class="default-btn" id="delete-btn" onclick="deleteEvent()"
                                    style="display:none; background:#dc3545;">Delete</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        const toggleBtn = document.getElementById("scheduleToggleBtn");
        const offcanvas = document.getElementById("offcanvasRight");

        const bsOffcanvas = new bootstrap.Offcanvas(offcanvas);

        offcanvas.addEventListener('shown.bs.offcanvas', () => {
            toggleBtn.querySelector('.right-arrow').classList.remove('d-none');
            toggleBtn.querySelector('.left-arrow').classList.add('d-none');
        });

        offcanvas.addEventListener('hidden.bs.offcanvas', () => {
            toggleBtn.querySelector('.left-arrow').classList.remove('d-none');
            toggleBtn.querySelector('.right-arrow').classList.add('d-none');
        });
    </script>
    <script>
        const calendar = document.getElementById("calendar");
        const monthYear = document.getElementById("month-year");
        const viewSelector = document.getElementById("viewSelector");

        let currentDate = new Date();
        let selectedDate = "";
        let editIndex = null;
        const events = {}; // { "YYYY-M-D": [{ time, name, status }] }

        function renderCalendar() {
            const view = viewSelector.value;
            calendar.innerHTML = "";
            calendar.className = "";

            const today = new Date();
            const todayKey = `${today.getFullYear()}-${today.getMonth() + 1}-${today.getDate()}`;
            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();
            const day = currentDate.getDate();

            if (view === "month") {
                calendar.style.display = "grid";
                calendar.style.gridTemplateColumns = "repeat(7, 1fr)";
                calendar.style.height = "auto";
                calendar.style.gap = "5px";
                calendar.style.gridTemplateRows = "auto";

                const firstDay = new Date(year, month, 1).getDay();
                const totalDays = new Date(year, month + 1, 0).getDate();

                ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"].forEach(d => {
                    const div = document.createElement("div");
                    div.className = "day-name";
                    // div.add.className = "bg-light-blue";
                    div.innerText = d;
                    calendar.appendChild(div);
                });

                for (let i = 0; i < firstDay; i++) {
                    calendar.innerHTML += `<div class="day"></div>`;
                }

                for (let d = 1; d <= totalDays; d++) {
                    const dateKey = `${year}-${month + 1}-${d}`;
                    const div = createDayBox(dateKey, d, todayKey);
                    calendar.appendChild(div);
                }

                monthYear.innerText = `${new Intl.DateTimeFormat('en', { month: 'long' }).format(currentDate)} ${year}`;

            } else if (view === "week") {
                // WEEK VIEW - Grid layout with time column and 7 day columns
                calendar.className = "week-view-scheduler";
                calendar.style.display = "grid";
                calendar.style.gridTemplateColumns = "60px repeat(7, 1fr)";
                calendar.style.gridTemplateRows = "40px repeat(24, 40px)";
                calendar.style.height = "1000px";
                calendar.style.gap = "1px";
                calendar.style.border = "1px solid #ccc";
                calendar.style.borderRadius = "10px";
                calendar.style.background = "white";
                calendar.style.boxShadow = "0 2px 10px rgba(0,0,0,0.1)";
                calendar.style.overflowY = "auto";

                // Get the start of the week (Sunday)
                const startOfWeek = new Date(currentDate);
                startOfWeek.setDate(day - currentDate.getDay());

                // Time header (top-left corner)
                const timeHeader = document.createElement("div");
                timeHeader.className = "week-view-time-header";
                timeHeader.textContent = "Time";
                calendar.appendChild(timeHeader);

                // Day headers
                const dayNames = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
                for (let i = 0; i < 7; i++) {
                    const dayDate = new Date(startOfWeek);
                    dayDate.setDate(startOfWeek.getDate() + i);
                    const dayKey = `${dayDate.getFullYear()}-${dayDate.getMonth() + 1}-${dayDate.getDate()}`;

                    const dayHeader = document.createElement("div");
                    dayHeader.className = "week-view-day-header";
                    if (dayKey === todayKey) dayHeader.classList.add("today");
                    dayHeader.style.gridColumn = i + 2;
                    dayHeader.style.gridRow = 1;
                    dayHeader.innerHTML = `
            <div style="font-size: 12px; font-weight: normal;">${dayNames[i]}</div>
            <div style="font-size: 16px;">${dayDate.getDate()}</div>
          `;
                    calendar.appendChild(dayHeader);
                }

                // Time slots and day slots
                for (let hour = 0; hour < 24; hour++) {
                    // Time label
                    const timeCell = document.createElement("div");
                    timeCell.className = "week-view-time-cell";
                    timeCell.style.gridColumn = 1;
                    timeCell.style.gridRow = hour + 2;
                    timeCell.textContent = hour.toString().padStart(2, "0") + ":00";
                    calendar.appendChild(timeCell);

                    // Day slots for this hour
                    for (let dayIndex = 0; dayIndex < 7; dayIndex++) {
                        const dayDate = new Date(startOfWeek);
                        dayDate.setDate(startOfWeek.getDate() + dayIndex);
                        const dayKey = `${dayDate.getFullYear()}-${dayDate.getMonth() + 1}-${dayDate.getDate()}`;

                        const slot = document.createElement("div");
                        slot.className = "week-view-slot";
                        if (dayKey === todayKey) slot.classList.add("today");
                        slot.style.gridColumn = dayIndex + 2;
                        slot.style.gridRow = hour + 2;
                        slot.dataset.date = dayKey;
                        slot.dataset.hour = hour;

                        // Add events for this time slot
                        if (events[dayKey]) {
                            events[dayKey].forEach((ev, i) => {
                                if (ev.time.startsWith(hour.toString().padStart(2, "0"))) {
                                    const evDiv = document.createElement("div");
                                    evDiv.className = `week-view-event ${ev.status || 'pending'}`;
                                    //   evDiv.textContent = ev.name;
                                    evDiv.innerHTML =
                                        `${ev.name} <span class="event-status-label ${ev.status || 'pending'}">(${ev.status})</span>`;

                                    evDiv.title = `${ev.time} ${ev.name} (${ev.status || 'pending'})`;
                                    evDiv.onclick = e => {
                                        e.stopPropagation();
                                        openPopup(dayKey, i);
                                    };
                                    slot.appendChild(evDiv);
                                }
                            });
                        }

                        // Click to add event
                        slot.addEventListener("click", () => {
                            selectedDate = dayKey;
                            editIndex = null;
                            document.getElementById("popup-date").innerText =
                                `Add Event for ${dayKey} at ${hour.toString().padStart(2, "0")}:00`;
                            document.getElementById("event-time").value = hour.toString().padStart(2, "0") + ":00";
                            document.getElementById("event-name").value = "";
                            document.getElementById("delete-btn").style.display = "none";

                            document.getElementById("popup").style.display = "block";
                            document.getElementById("overlay").style.display = "block";
                        });

                        calendar.appendChild(slot);
                    }
                }

                monthYear.innerText = `Week of ${startOfWeek.toDateString()}`;

            } else if (view === "day") {
                // DAY VIEW - custom layout with time column and timeline grid
                calendar.style.display = "grid";
                calendar.style.height = "960px"; // 24 * 40px
                calendar.style.gridTemplateColumns = "60px 1fr";
                calendar.style.gridTemplateRows = "40px 1fr";
                calendar.style.border = "1px solid #ccc";
                calendar.style.borderRadius = "10px";
                calendar.style.background = "white";
                calendar.style.boxShadow = "0 2px 10px rgba(0,0,0,0.1)";
                calendar.style.gap = "0";
                calendar.style.padding = "0";

                // Clear calendar content
                calendar.innerHTML = "";

                // Left time labels container
                const timeLabelCol = document.createElement("div");
                timeLabelCol.className = "day-view-time-label";

                // Add heading text
                const heading = document.createElement("div");
                heading.className = "time-label-heading time-cell";
                heading.textContent = "Time"; // You can change this text as needed
                timeLabelCol.appendChild(heading);

                // Add time labels
                for (let hour = 0; hour < 24; hour++) {
                    const timeCell = document.createElement("div");
                    timeCell.className = "time-cell";
                    timeCell.textContent = hour.toString().padStart(2, "0") + ":00";
                    timeLabelCol.appendChild(timeCell);
                }

                calendar.appendChild(timeLabelCol);

                // Top date header (above timeline)
                const dateHeader = document.createElement("div");
                dateHeader.className = "day-view-date-header";
                dateHeader.textContent = currentDate.toDateString();
                calendar.appendChild(dateHeader);

                // Timeline slots container
                const timeline = document.createElement("div");
                timeline.className = "day-view-timeline";

                // Generate slots for each hour with events
                for (let hour = 0; hour < 24; hour++) {
                    const slot = document.createElement("div");
                    slot.className = "day-view-slot";
                    slot.dataset.hour = hour;
                    slot.textContent = ""; // blank slot text

                    // Show events for this hour (if any)
                    const dateKey = `${year}-${month + 1}-${day}`;
                    if (events[dateKey]) {
                        events[dateKey].forEach((ev, i) => {
                            // Match event hour to show it here
                            if (ev.time.startsWith(hour.toString().padStart(2, "0"))) {
                                const evDiv = document.createElement("div");
                                evDiv.className = `day-view-event ${ev.status || 'pending'}`;
                                evDiv.textContent = ev.name;
                                evDiv.title = `${ev.time} ${ev.name} (${ev.status || 'pending'})`;
                                evDiv.onclick = e => {
                                    e.stopPropagation();
                                    openPopup(dateKey, i);
                                };
                                slot.appendChild(evDiv);
                            }
                        });
                    }

                    // Clicking a slot opens popup to add event at that hour
                    slot.addEventListener("click", () => {
                        selectedDate = dateKey;
                        editIndex = null;
                        document.getElementById("popup-date").innerText =
                            `Add Event for ${dateKey} at ${hour.toString().padStart(2, "0")}:00`;
                        document.getElementById("event-time").value = hour.toString().padStart(2, "0") + ":00";
                        document.getElementById("event-name").value = "";
                        document.getElementById("delete-btn").style.display = "none";

                        document.getElementById("popup").style.display = "block";
                        document.getElementById("overlay").style.display = "block";
                    });

                    timeline.appendChild(slot);
                }

                calendar.appendChild(timeline);

                monthYear.innerText = currentDate.toDateString();
            }
        }

        function createDayBox(dateKey, label, todayKey) {
            const div = document.createElement("div");
            div.className = "day";
            if (dateKey === todayKey) div.classList.add("today");

            div.setAttribute("data-date", dateKey);
            div.innerHTML = `<div class="day-number">${label}</div>`;

            if (events[dateKey]) {
                events[dateKey].forEach((ev, i) => {
                    const evDiv = document.createElement("div");
                    evDiv.className = "event";
                    evDiv.innerHTML =
                        `<strong>${ev.time}</strong>  <span class="event-status-label ${ev.status || 'pending'}">(${ev.status})</span> <br> <span>${ev.name}</span>`;
                    evDiv.onclick = (e) => {
                        e.stopPropagation();
                        openPopup(dateKey, i);
                    };
                    div.appendChild(evDiv);
                });
            }

            div.onclick = () => openPopup(dateKey);
            return div;
        }

        function changeMonth(delta) {
            const view = viewSelector.value;
            if (view === "day") {
                currentDate.setDate(currentDate.getDate() + delta);
            } else if (view === "week") {
                currentDate.setDate(currentDate.getDate() + (delta * 7));
            } else {
                currentDate.setMonth(currentDate.getMonth() + delta);
            }
            renderCalendar();
        }

        function openPopup(dateKey, index = null) {
            selectedDate = dateKey;
            editIndex = index;

            document.getElementById("popup-date").innerText = (index === null ? "Add" : "Edit") + " Event for " + dateKey;
            const timeInput = document.getElementById("event-time");
            const nameInput = document.getElementById("event-name");
            const deleteBtn = document.getElementById("delete-btn");
            document.getElementById("repeat-type").value = "none";
            document.getElementById("repeat-count").style.display = "none";
            document.getElementById("repeat-count").value = "";



            if (index !== null) {
                const event = events[dateKey][index];
                timeInput.value = event.time;
                nameInput.value = event.name;

                // Set status radio button
                const statusRadio = document.querySelector(
                    `input[name="event-status"][value="${event.status || 'pending'}"]`);
                if (statusRadio) {
                    statusRadio.checked = true;
                }

                deleteBtn.style.display = "inline-block";
            } else {
                timeInput.value = "";
                nameInput.value = "";

                // Default to pending status
                document.getElementById("status-pending").checked = true;

                deleteBtn.style.display = "none";
            }

            document.getElementById("popup").style.display = "block";
            document.getElementById("overlay").style.display = "block";
        }

        function closePopup() {
            document.getElementById("popup").style.display = "none";
            document.getElementById("overlay").style.display = "none";
        }

        function saveEvent() {
            const time = document.getElementById("event-time").value;
            const name = document.getElementById("event-name").value.trim();
            const status = document.querySelector('input[name="event-status"]:checked').value;

            if (!time || !name) return alert("Please fill all fields");

            if (!events[selectedDate]) events[selectedDate] = [];

            // if (editIndex !== null) {
            //     events[selectedDate][editIndex] = { time, name, status };
            // } else {
            //     events[selectedDate].push({ time, name, status });
            // }
            // const repeatEnabled = document.getElementById("repeat-event-toggle").checked;
            // const repeatDays = parseInt(document.getElementById("repeat-days").value) || 0;

            const repeatType = document.getElementById("repeat-type").value;
            const repeatCount = parseInt(document.getElementById("repeat-count").value) || 0;
            const startDate = new Date(selectedDate);

            if (editIndex !== null) {
                events[selectedDate][editIndex] = {
                    time,
                    name,
                    status
                };
            } else {
                const addEventToDate = (date) => {
                    const key = `${date.getFullYear()}-${date.getMonth() + 1}-${date.getDate()}`;
                    if (!events[key]) events[key] = [];
                    events[key].push({
                        time,
                        name,
                        status
                    });
                };

                if (repeatType === "daily" && repeatCount > 0) {
                    for (let i = 1; i <= repeatCount; i++) {
                        const date = new Date(startDate);
                        date.setDate(startDate.getDate() + i);
                        addEventToDate(date);
                    }
                } else if (repeatType === "weekly" && repeatCount > 0) {
                    for (let i = 0; i <= repeatCount; i++) {
                        const date = new Date(startDate);
                        date.setDate(startDate.getDate() + (i * 7));
                        addEventToDate(date);
                    }
                } else {
                    addEventToDate(startDate);
                }
            }


            closePopup();
            renderCalendar();
        }

        function deleteEvent() {
            if (editIndex !== null && events[selectedDate]) {
                events[selectedDate].splice(editIndex, 1);
                if (events[selectedDate].length === 0) delete events[selectedDate];
                closePopup();
                renderCalendar();
            }
        }

        renderCalendar();

        function toggleRepeatInputs() {
            const repeatType = document.getElementById("repeat-type").value;
            const repeatCountInput = document.getElementById("repeat-count");
            repeatCountInput.style.display = repeatType === "none" ? "none" : "block";
        }
    </script>
@endsection
