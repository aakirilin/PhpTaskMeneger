
<div class="row">

<div class=col-lg-6>
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">Calendar</h3>
        </div>
        <table class="table text-center">
            <thead>
                <tr>
                    <th>пон</th>
                    <th>вто</th>
                    <th>сре</th>
                    <th>чет</th>
                    <th>пят</th>
                    <th>суб</th>
                    <th>вос</th>
                </tr>
            </thead>   
            <tbody>
                <?php
                    $year = ctype_digit($_GET['yaer']) ? intval($_GET['yaer']) : date("Y"); 
                    $month = ctype_digit($_GET['month']) ? intval($_GET['month']) : date("m"); 
                    
                    if($month==0){
                        $year =  $year - 1;
                        $month = 12;
                    }
                    
                    if($month<0){
                        $year =  round($year - ($month / 12));
                        $month = 12 + $month;
                    }

                    if($month>12){
                        $year =  round($year + ($month / 12));
                        $month = $month % 12;
                    }

                    $day = ($_GET['day'] ? $_GET['day'] : date("d"));

                    $count_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);
                    
                    if($day <= 0){
                        $day = 1;
                    }

                    if($day > $count_days){
                        $day = $count_days;
                    }


                    $select_day = $day . "-" . $month . "-" . $year; 


                    $date_start = $year ."-" . $month . "-01" ;
                    $date_end = $year ."-" . $month . "-" . $count_days ;
                    $model = new EventModel();
                    $reqest = new SqlReqest();
                    $reqest->condiotions = " user_id =" . $_SESSION["user.id"] . " and dt BETWEEN '$date_start' and '$date_end' ";
                    $events = $model->select($reqest);

                    $get_event_cutent_day = function($day_of_month)  use($events)
                    {
                        $event_cutent_day_filter = function($e)  use($day_of_month){
                            return (date("d", strtotime($e->dt)) == $day_of_month);
                        };
                        return array_filter($events, $event_cutent_day_filter);
                    };

                    $d = 0;
                    print "<div class='d-flex flex-row align-items-center justify-content-around'>";
                    print "<a class='btn' href='/home?yaer=". $year ."&month=". $month - 1 ."&day=". ($d + 1) ."'><</a>";

                    print "<div> " . $select_day . " </div>";
                    print "<a class='btn' href='/home?yaer=". $year ."&month=". $month + 1 ."&day=". ($d + 1) ."'>></a>";
                    print "</div>";
                    for($i = 0; $i <= 40; $i+=7){
                        print "<tr>";
                        for($j = 1; $j <= 7; $j++){
                            if($d < $count_days){
                                $d++;
                                $curetn_day = strtotime("$year-$month-$d");
                                $day_of_week = date("N", $curetn_day);

                                while($day_of_week > 1 && $d == 1){
                                    $day_of_week -= 1;
                                    $j++;
                                    print "<td></td>";
                                }
                                $is_curent_day = ($year == date("Y") && $month == date("m") && $d == date("d"));
                                $day_button_style = $is_curent_day ? "text-primary" : "";
                                
                                $evs = $get_event_cutent_day($d);
                                $day_button_style = count($evs) ? " btn-outline-danger "  . $day_button_style: $day_button_style;

                                print "<td>";
                                print "<a class='btn $day_button_style'  href='/home?yaer=". $year ."&month=". $month ."&day=". $d ."'>" . $d . "</a>";
                                print "</td>";
                            }
                        }
                        print "</tr>";
                    }

                ?>
            </tbody>
        </table>
    </div>
</div>

<div class="col-lg-6">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">New event</h3>
        </div>

        <form class="card-body" method="POST">

            <?php
                print "<input hidden name='year' value='". $year ."' />
                       <input hidden name='month' value='". $month ."' />
                       <input hidden name='day' value='". $day ."' />";
            ?>

            <div class="col-auto">
                <lable class="form-label" for="header">Title</lable>
                <textarea class="form-control"  type="text" id="header" name="header"></textarea>
            </div>

            <div class="col-auto">
                <lable class="form-label" for="content">Text</lable>
                <textarea class="form-control"  type="text" id="content" name="content"></textarea>
            </div>

            <button class="btn btn-primary mt-3" type="submit">Add</button>
        </form>

        <div><?php print $_SESSION["login.error"]; $_SESSION["login.error"] = ""; ?></div>
    </div>

</div>

</div>

<div class="col">
    <?php
        $date = $year ."-" . $month . "-" . $day ;
        $return_url = "/home?yaer=". $year ."&month=". $month ."&day=". $day;

        $model = new EventModel();
        $reqest = new SqlReqest();
        $reqest->condiotions = " user_id =" . $_SESSION["user.id"] . " and dt='" . $date . "'";
        $events = $model->select($reqest);

        print "<div class='card mt-3 mb-3'>";
        print "<div class='card-header d-flex'><h3> Events of $day-$month-$year year </h3></div>";
        foreach($events as $event){
            print "<div class='card m-3'>";
            print "<div class='card-body'>";
            print "<a href='/event/" . $event->id . "'>$event->header</a>";
            print "<p>$event->content</p>";
            print "<form method='POST' action='/deleteevent'>
            <input hidden name='id' value='". $event->id ."' />
            <input hidden name='return_url' value='". $return_url ."' />
            <button class='btn btn-danger'>Delete</button></form>";
            print "</div>";
            print "</div>";
        }
        print "</div>";
        print "</div>";
    ?>

</div>