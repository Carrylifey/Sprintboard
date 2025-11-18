<x-app-layout>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sprintboard — HTML-Only Trello UI</title>
  <style>
    :root{
      --bg:#0f1115; --panel:#151923; --muted:#222838; --soft:#1b2130; --text:#e6e9ef; --sub:#b3b9c6;
      --brand:#6ea8fe; --accent:#7ee787; --danger:#ff7b72; --warn:#f2cc60; --shadow:0 10px 30px rgba(0,0,0,.35);
      --radius:16px; --card-radius:14px;
    }
    *{box-sizing:border-box}
    html,body{height:100%}
    body{margin:0; background:linear-gradient(180deg,#0b0d12, #0f1115 120%); color:var(--text); font:15px/1.5 system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, Noto Sans, Arial, sans-serif}
    .app{display:grid; grid-template-rows:auto 1fr; height:100%;}

    /* Header */
    .topbar{position:sticky; top:0; z-index:5; display:flex; align-items:center; gap:.75rem; padding:12px 16px; background:rgba(15,17,21,.65); backdrop-filter:saturate(140%) blur(8px); border-bottom:1px solid #1b2231}
    .logo{display:flex; align-items:center; gap:.6rem; font-weight:700; letter-spacing:.4px}
    .logo-dot{width:10px; height:10px; border-radius:50%; background:linear-gradient(135deg,var(--brand),#9ad0ff)}
    .divider{flex:0 0 1px; align-self:stretch; background:#22293a; margin:0 .25rem}
    .board-title{font-size:15px; font-weight:600; padding:.4rem .6rem; border-radius:999px; background:var(--soft);}
    .spacer{flex:1}
    .chip{font-size:12px; color:var(--sub); background:var(--soft); padding:.35rem .6rem; border-radius:999px; border:1px solid #232a3b}
    .search{display:flex; align-items:center; gap:.5rem; background:var(--soft); border:1px solid #232a3b; padding:.45rem .6rem; border-radius:999px}
    .search input{all:unset; width:220px; color:var(--text)}
    .btn{appearance:none; border:1px solid #2a3247; background:var(--panel); color:var(--text); padding:.5rem .8rem; border-radius:10px; cursor:pointer}
    .btn.primary{background:linear-gradient(180deg,#2a3350,#202844); border-color:#343e5a}
    .btn:hover{filter:brightness(1.05)}

    /* Board */
    .board{height:100%; overflow:auto; padding:16px;}
    .columns{display:grid; grid-auto-flow:column; grid-auto-columns:minmax(285px, 320px); gap:14px; align-items:start}

    /* Column */
    .column{background:linear-gradient(180deg,#121725, #121724); border:1px solid #1f2536; border-radius:var(--radius); box-shadow:var(--shadow); display:flex; flex-direction:column; min-height:120px;}
    .col-head{display:flex; align-items:center; gap:.5rem; padding:10px 12px; border-bottom:1px solid #1c2334}
    .col-title{font-weight:600}
    .col-count{margin-left:auto; font-size:12px; color:var(--sub); background:#0e1320; border:1px solid #1f2740; padding:.2rem .45rem; border-radius:8px}
    .col-wip{font-size:11px; color:#9fb3ff; background:#0f1733; border:1px dashed #2e3a6b; padding:.15rem .4rem; border-radius:6px}
    .cards{display:flex; flex-direction:column; gap:10px; padding:10px; max-height:65vh; overflow:auto}
    .add-card{margin:8px 10px 12px;}

    /* Card */
    .card{background:linear-gradient(180deg,#171d2c,#151b29); border:1px solid #212943; border-radius:var(--card-radius); padding:10px; display:grid; gap:8px; box-shadow:0 8px 18px rgba(0,0,0,.25)}
    .labels{display:flex; flex-wrap:wrap; gap:6px}
    .label{height:8px; width:28px; border-radius:999px; border:1px solid rgba(255,255,255,.12)}
    .l-green{background:#2ecc71} .l-blue{background:#3498db} .l-red{background:#e74c3c} .l-purple{background:#9b59b6} .l-yellow{background:#f1c40f}
    .title{font-weight:600}
    .meta{display:flex; flex-wrap:wrap; gap:8px; align-items:center}
    .pill{font-size:12px; color:var(--sub); background:#0f1524; border:1px solid #232f50; padding:.2rem .45rem; border-radius:999px}
    .assignee{width:22px; height:22px; border-radius:50%; background:#2b3350; display:inline-grid; place-items:center; font-size:11px; border:1px solid #3a466a}
    .progress{height:6px; background:#0e1422; border:1px solid #1f2945; border-radius:6px; overflow:hidden}
    .progress > i{display:block; height:100%; width:40%; background:linear-gradient(90deg,var(--accent),#9ff7a1)}

    /* Drawer (placeholder only) */
    .drawer{position:fixed; top:0; right:0; width:min(420px, 92vw); height:100%; background:#0f1320; border-left:1px solid #1b2440; transform:translateX(100%); transition:transform .25s ease; z-index:10}
    .drawer.open{transform:none}
    .drawer-head{display:flex; align-items:center; justify-content:space-between; padding:14px; border-bottom:1px solid #1b2440}
    .drawer-body{padding:14px; overflow:auto; height:calc(100% - 56px)}

    /* Modal (placeholder only) */
    .modal{position:fixed; inset:0; display:none; place-items:center; background:rgba(4,6,12,.6); z-index:20}
    .modal > .sheet{width:min(560px, 94vw); background:#0f1320; border:1px solid #1b2440; border-radius:16px; padding:16px; box-shadow:var(--shadow)}

    /* Helpers */
    .sr-only{position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0}
    .ghost{opacity:.5}

    /* Responsive */
    @media (max-width: 900px){
      .search input{width:120px}
      .columns{grid-auto-columns:minmax(260px, 300px)}
    }
  </style>
</head>
<body>
  <div class="app" data-board-id="demo-board-1">
    <!-- Top Bar -->
    <header class="topbar" role="banner">
      <div class="logo" aria-label="Sprintboard">
        <i class="logo-dot" aria-hidden="true"></i>
        <span>SPRINTBOARD</span>
      </div>
      <span class="divider" aria-hidden="true"></span>
      <span class="board-title" data-board-title>Q4 Delivery Plan</span>
      <span class="chip" title="Team size">Team · 6</span>
      <span class="chip" title="WIP policy">WIP: gentle</span>
      <div class="spacer"></div>
      <label class="search" aria-label="Search tasks">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M21 21l-3.9-3.9M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z" stroke="currentColor" stroke-width="1.5"/></svg>
        <input type="search" placeholder="Search tasks" aria-label="Search" />
      </label>
      <button class="btn" data-action="toggle-drawer" aria-controls="task-drawer" aria-expanded="false">Open details</button>
      <button class="btn primary" data-action="add-column">Add column</button>
    </header>

    <!-- Board -->
    <main class="board" role="main">
      <section class="columns" aria-label="Board columns" role="list" data-columns>

        <!-- Column: Backlog -->
        <article class="column" role="region" aria-labelledby="col-backlog-title" data-column-id="col-backlog" data-wip-limit="7">
          <header class="col-head">
            <h2 id="col-backlog-title" class="col-title">Backlog</h2>
            <span class="col-wip" title="Work in progress limit">WIP ≤ 7</span>
            <span class="col-count" data-col-count>4</span>
          </header>
          <div class="cards" role="list" aria-label="Backlog cards">
            <div class="card" role="listitem" tabindex="0" data-card-id="T-1024">
              <div class="labels"><i class="label l-blue"></i><i class="label l-yellow"></i></div>
              <div class="title">User auth welcome flow</div>
              <div class="meta">
                <span class="pill" aria-label="Due">Due Fri</span>
                <span class="pill">Priority: High</span>
                <span class="assignee" title="Assignee">AK</span>
              </div>
              <div class="progress" aria-label="Checklist progress"><i style="width:60%"></i></div>
            </div>

            <div class="card" role="listitem" tabindex="0" data-card-id="T-1025">
              <div class="labels"><i class="label l-green"></i></div>
              <div class="title">Board search quick filter</div>
              <div class="meta">
                <span class="pill">No due date</span>
                <span class="assignee" title="Assignee">CN</span>
              </div>
            </div>

            <div class="card" role="listitem" tabindex="0" data-card-id="T-1026">
              <div class="labels"><i class="label l-purple"></i></div>
              <div class="title">CSV import (template)</div>
              <div class="meta"><span class="pill">Later</span></div>
            </div>

            <div class="card" role="listitem" tabindex="0" data-card-id="T-1027">
              <div class="labels"><i class="label l-red"></i></div>
              <div class="title">Rate limit comments</div>
              <div class="meta"><span class="pill">Security</span><span class="assignee">RB</span></div>
            </div>
          </div>
          <div class="add-card"><button class="btn" data-action="add-card" data-target="col-backlog">Add card</button></div>
        </article>

        <!-- Column: In Progress -->
        <article class="column" role="region" aria-labelledby="col-progress-title" data-column-id="col-progress">
          <header class="col-head">
            <h2 id="col-progress-title" class="col-title">In Progress</h2>
            <span class="col-count" data-col-count>2</span>
          </header>
          <div class="cards" role="list" aria-label="In Progress cards">
            <div class="card" role="listitem" tabindex="0" data-card-id="T-2001">
              <div class="labels"><i class="label l-blue"></i><i class="label l-green"></i></div>
              <div class="title">Drag & drop choreography</div>
              <div class="meta"><span class="pill">Due Today</span><span class="assignee">AM</span></div>
              <div class="progress" aria-label="Checklist progress"><i style="width:35%"></i></div>
            </div>
            <div class="card" role="listitem" tabindex="0" data-card-id="T-2002">
              <div class="labels"><i class="label l-yellow"></i></div>
              <div class="title">Task drawer design</div>
              <div class="meta"><span class="pill">Priority: Med</span><span class="assignee">LK</span></div>
            </div>
          </div>
          <div class="add-card"><button class="btn" data-action="add-card" data-target="col-progress">Add card</button></div>
        </article>

        <!-- Column: Done -->
        <article class="column" role="region" aria-labelledby="col-done-title" data-column-id="col-done">
          <header class="col-head">
            <h2 id="col-done-title" class="col-title">Done</h2>
            <span class="col-count" data-col-count>3</span>
          </header>
          <div class="cards" role="list" aria-label="Done cards">
            <div class="card" role="listitem" tabindex="0" data-card-id="T-3001">
              <div class="labels"><i class="label l-green"></i></div>
              <div class="title">Breeze auth hook-up</div>
              <div class="meta"><span class="pill">Merged</span><span class="assignee">YO</span></div>
            </div>
            <div class="card" role="listitem" tabindex="0" data-card-id="T-3002">
              <div class="labels"><i class="label l-blue"></i></div>
              <div class="title">Board layout baseline</div>
              <div class="meta"><span class="pill">QA Passed</span></div>
            </div>
            <div class="card" role="listitem" tabindex="0" data-card-id="T-3003">
              <div class="labels"><i class="label l-purple"></i></div>
              <div class="title">Seed demo data</div>
              <div class="meta"><span class="pill">Shipped</span></div>
            </div>
          </div>
          <div class="add-card"><button class="btn" data-action="add-card" data-target="col-done">Add card</button></div>
        </article>

      </section>
    </main>

    <!-- Drawer placeholder (no JS) -->
    <aside id="task-drawer" class="drawer" aria-hidden="true" aria-label="Task details drawer">
      <div class="drawer-head">
        <strong>Task title</strong>
        <button class="btn" data-action="close-drawer">Close</button>
      </div>
      <div class="drawer-body">
        <p>This is a static placeholder. Wire your JS or Blade interactions to open/close and inject task content.</p>
        <ul>
          <li><span class="pill">Assignee: You</span></li>
          <li><span class="pill">Due: Tomorrow</span></li>
          <li><span class="pill">Labels: Blue, Green</span></li>
        </ul>
        <h4>Description</h4>
        <p>Markdown or WYSIWYG goes here.</p>
        <h4>Activity</h4>
        <p>No activity yet.</p>
      </div>
    </aside>

    <!-- Modal placeholder (no JS) -->
    <div class="modal" role="dialog" aria-modal="true" aria-label="Add card">
      <div class="sheet">
        <h3>Create a new card</h3>
        <p>This is a static mock. Replace with your Blade form.</p>
        <div style="display:flex; gap:.5rem; margin-top:10px">
          <button class="btn primary">Save</button>
          <button class="btn">Cancel</button>
        </div>
      </div>
    </div>

  </div>

  <!-- No JS included. Hook your logic via data-attributes: data-columns, data-column-id, data-card-id, data-action. -->
</body>
</html>

</x-app-layout>
