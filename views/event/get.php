<?php 
    $event_id = $state->parsed_url->variables["id"];

    $model = new EventModel();
    $reqest = new SqlReqest();
    $reqest->condiotions = " id =" . $event_id . " and user_id =" . $_SESSION["user.id"];
    $events = $model->select($reqest);
    $event = $events[0];

    $model = new EventCommentModel();
    $reqest = new SqlReqest();
    $reqest->condiotions = " event_id =" . $event_id  ." and user_id =" . $_SESSION["user.id"];
    $reqest->order = " dt";
    $event_comments = $model->select($reqest);

    $return_url = "/event/$event_id";
?>

<div class="card mb-3">
  <div class="card-header d-flex flex-row justify-content-between">
    <?php print "<div>$event->header</div>" . "<div>" . date("d-m-Y", strtotime($event->dt)) . "</div>"; ?>
  </div>
  <div class="card-body">
    <p class="card-text"><?php print $event->content; ?></p>
    <h5>Comments</h5>
    <?php

      foreach($event_comments as $event_comment){
        print "<div class='d-flex flex-row justify-content-between'>
              <p class='card-text col-11'>" . $event_comment->content . "</p>
              <p class='card-text col-1'>" . date("d-m-Y", strtotime($event_comment->dt)) . "</p>
              </div>
              
              <form method='POST' action='/deleteeventcomment'>
                <input hidden name='id' value='". $event_comment->id ."' />
                <input hidden name='return_url' value='". $return_url ."' />
                <button class='btn btn-danger'>Delete</button>
              </form>
              
              <hr/>";
      }

    ?>
    <h5>New cooment</h5>
    <form method="POST"> 

    <div class="col-auto">
            <lable class="form-label" for="content">Text</lable>
            <textarea class="form-control"  type="text" id="content" name="content"></textarea>
        </div>

        <button class="btn btn-primary mt-3" type="submit">Add</button>
    </form>
  </div>
</div>


