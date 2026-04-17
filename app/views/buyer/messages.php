<div class="dash-header"></div>
<div class="chat-wrap">
  <div class="chat-contacts">
    <?php if($contacts): ?>
    <?php foreach($contacts as $c): ?>
    <a href="?with=<?= $c['id'] ?>" style="text-decoration:none">
      <div class="chat-contact <?= $withId==$c['id']?'active':'' ?>">
        <img src="<?= $c['avatar'] !== 'default.png' ? uploadUrl($c['avatar'],'avatars') : 'https://ui-avatars.com/api/?name='.urlencode($c['name']).'&background=2d8a4e&color=fff' ?>" alt="">
        <div style="flex:1;min-width:0">
          <div style="font-weight:700;font-size:.88rem"><?= e($c['name']) ?></div>
          <div style="font-size:.76rem;color:var(--text-light);overflow:hidden;white-space:nowrap;text-overflow:ellipsis"><?= e($c['last_message'] ?? '') ?></div>
        </div>
        <?php if($c['unread']>0): ?><span class="badge-count" style="position:static;background:var(--green)"><?= $c['unread'] ?></span><?php endif; ?>
      </div>
    </a>
    <?php endforeach; ?>
    <?php else: ?>
    <div class="empty-state" style="padding:24px"><i class="fas fa-comments" style="font-size:2rem"></i><p style="font-size:.82rem">No conversations yet</p></div>
    <?php endif; ?>
  </div>
  <div class="chat-body">
    <?php if($withId): ?>
    <div class="chat-messages" id="chatMsgs">
      <?php foreach($conversation as $msg): ?>
      <div>
        <div class="msg <?= $msg['sender_id']==$_SESSION['user_id']?'sent':'recv' ?>"><?= nl2br(e($msg['message'])) ?></div>
        <div class="msg-time" style="text-align:<?= $msg['sender_id']==$_SESSION['user_id']?'right':'left' ?>"><?= timeAgo($msg['created_at']) ?></div>
      </div>
      <?php endforeach; ?>
    </div>
    <form method="POST" action="<?= url('buyer/messages/send') ?>" class="chat-input-row">
      <?= csrf() ?>
      <input type="hidden" name="receiver_id" value="<?= $withId ?>">
      <input type="text" name="message" class="form-control" placeholder="Type a message..." required autocomplete="off">
      <button class="btn btn-primary"><i class="fas fa-paper-plane"></i></button>
    </form>
    <?php else: ?>
    <div class="empty-state"><i class="fas fa-comments"></i><h4>Select a conversation</h4><p>Choose a contact from the list to start chatting.</p></div>
    <?php endif; ?>
  </div>
</div>
<script>var msgs=document.getElementById('chatMsgs');if(msgs)msgs.scrollTop=msgs.scrollHeight;</script>