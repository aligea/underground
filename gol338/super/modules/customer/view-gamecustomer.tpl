    <div class="row">

      <div class="col-md-12">
         <div class="table-responsive">
          <table class="table">
            <thead>
              <th>Username</th>
              <th>Game</th>
              <th>Game id</th>
            </thead>
            <tbody>
              {foreach from=$data item=game}
                <tr>
                  <td>{$game.username}</td>
                  <td>{$game.game}</td>
                  <td>{$game.gameid}</td>
                </tr>
              {/foreach}
            </tbody>
          </table>
        </div> 
      </div>

    </div>
