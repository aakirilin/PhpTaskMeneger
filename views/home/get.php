<h3>Calendar</h3>

<div class="row">

<div class=col-md-6>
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
            if($month<=0){
                $year =  $year + ($month % 12);
                $month = 12 + $month;
            }
            
            if($month>12){
                $year =  $year - ($month % 12);
                $month = $month - 12;
            }

            $count_days = cal_days_in_month(CAL_GREGORIAN, $month, $year);

            $d = 0;
            print "<div class='d-flex flex-row align-items-center justify-content-around'>";
            print "<a class='btn' href='/home?yaer=". $year ."&month=". $month - 1 ."&day=". ($d + 1) ."'><</a>";
            $select_day = ($_GET['day'] ? $_GET['day'] : "01") . "-" . $month . "-" . $year; 
            print "<div> " . $select_day . " </div>";
            print "<a class='btn' href='/home?yaer=". $year ."&month=". $month + 1 ."&day=". ($d + 1) ."'>></a>";
            print "</div>";
            for($i = 0; $i <= 40; $i+=7){
                print "<tr>";
                for($j = 1; $j <= 7; $j++){
                    if($d < $count_days){
                        $d++;
                        $day = strtotime("$year-$month-$d");
                        $day_of_week = date("N", $day);

                        while($day_of_week > 1 && $d == 1){
                            $day_of_week -= 1;
                            $j++;
                            print "<td></td>";
                        }

                        print "<td>";
                        print "<a class='btn'  href='/home?yaer=". $year ."&month=". $month ."&day=". $d ."'>" . $d . "</a>";
                        print "</td>";
                    }
                }
                print "</tr>";
            }

        ?>
    </tbody>
</table>
</div>

<div class="col-md-6">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">New event</h3>
        </div>

        <form class="card-body" method="POST">

            <?php
                $year = ctype_digit($_GET['yaer']) ? intval($_GET['yaer']) : date("Y"); 
                $month = ctype_digit($_GET['month']) ? intval($_GET['month']) : date("m"); 
                if($month<=0){
                    $year =  $year + ($month % 12);
                    $month = 12 + $month;
                }
                
                if($month>12){
                    $year =  $year - ($month % 12);
                    $month = $month - 12;
                }
                $day = ($_GET['day'] ? $_GET['day'] : "01");

                print "<input hidden name='year' value='". $year ."' />";
                print "<input hidden name='month' value='". $month ."' />";
                print "<input hidden name='day' value='". $day ."' />";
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
        $year = ctype_digit($_GET['yaer']) ? intval($_GET['yaer']) : date("Y"); 
        $month = ctype_digit($_GET['month']) ? intval($_GET['month']) : date("m"); 
        if($month<=0){
            $year =  $year + ($month % 12);
            $month = 12 + $month;
        }
        
        if($month>12){
            $year =  $year - ($month % 12);
            $month = $month - 12;
        }
        $day = ($_GET['day'] ? $_GET['day'] : "01");
        $date = $year ."-" . $month . "-" . $day ;

        $model = new EventModel();
        $reqest = new SqlReqest();
        $reqest->condiotions = " user_id =" . $_SESSION["user.id"] . " and dt='" . $date . "'";
        $events = $model->select($reqest);



        foreach($events as $event){
            print "<div class='card mb-3'>";
            print "<div class='card-header'>" . $event->header . "</div>";
            print "<div class='card-body'>" . $event->content . "</div>";
            print "</div>";
        }
    ?>

</div>