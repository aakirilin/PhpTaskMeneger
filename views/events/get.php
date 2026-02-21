<?php 
    $model = new EventModel();
    $reqest = new SqlReqest();
    $reqest->condiotions = " user_id =" . $_SESSION["user.id"];
    $reqest->order = " dt, id";
    $events = $model->select($reqest);

    $return_url = "/events";
?>


<?php


foreach($events as $event){
  print "<div class='card mb-3'>
          <div class='card-header d-flex flex-row justify-content-between'>
            <a href='/event/" . $event->id . "'>$event->header</a>
            <p>" . date("d-m-Y", strtotime($event->dt)) . "</p>
          </div>
          <div class='card-body'>
            <p class='card-text'>$event->content</p>
              <form method='POST' action='/deleteevent'>
                <input hidden name='id' value='". $event->id ."' />
                <input hidden name='return_url' value='". $return_url ."' />
                <button class='btn btn-danger'>Delete</button>
              </form>
          </div>
        </div>";
}

?>

