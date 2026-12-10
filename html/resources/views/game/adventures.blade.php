@extends('layouts.game')

@section('content')
<div class="text-2xl font-bold leading-normal pb-5 drop-shadow-md">
    探險進度管理
</div>
<div class="w-full flex justify-center gap-1">
    <div class="w-64 h-full">
        <table class="w-full h-full text-left font-normal">
            <tr class="odd:bg-white even:bg-gray-100 dark:odd:bg-gray-700 dark:even:bg-gray-600">
                <th scope="row" class="bg-gray-300 dark:bg-gray-500 font-semibold text-lg p-2">學習單標題</th>
                <td class="p-2">{{ $adventure->worksheet->title }}</td>
            </tr>
            <tr class="odd:bg-white even:bg-gray-100 dark:odd:bg-gray-700 dark:even:bg-gray-600">
                <th scope="row" class="bg-gray-300 dark:bg-gray-500 font-semibold text-lg p-2">設計者</th>
                <td class="p-2">{{ $adventure->worksheet->teacher_name }}</td>
            </tr>
            <tr class="odd:bg-white even:bg-gray-100 dark:odd:bg-gray-700 dark:even:bg-gray-600">
                <th scope="row" class="bg-gray-300 dark:bg-gray-500 font-semibold text-lg p-2">科目名稱</th>
                <td class="p-2">{{ $adventure->worksheet->subject }}</td>
            </tr>
            <tr class="odd:bg-white even:bg-gray-100 dark:odd:bg-gray-700 dark:even:bg-gray-600">
                <th scope="row" class="bg-gray-300 dark:bg-gray-500 font-semibold text-lg p-2">適用年級</th>
                <td class="p-2">{{ $adventure->worksheet->grade->name }}</td>
            </tr>
            <tr class="bg-gray-300 dark:bg-gray-500">
                <th scope="row" colspan="2" class="font-semibold text-lg p-2">任務列表：</th>
            </tr>
            <tr class="odd:bg-white even:bg-gray-100 dark:odd:bg-gray-700 dark:even:bg-gray-600">
                <td colspan="2" class="p-2">
                    <button type="button" id="list0" onclick="task_process(0)" class="text-gray-500 hover:bg-teal-100" role="list">介紹</button>
                </td>
            </tr>
            @foreach ($adventure->worksheet->tasks as $t)
            <tr class="odd:bg-white even:bg-gray-100 dark:odd:bg-gray-700 dark:even:bg-gray-600">
                <td colspan="2" class="p-2">
                    <button type="button" id="list{{ $t->id }}" onclick="task_process({{ $t->id }})" class="text-gray-500 hover:text-teal-500" role="list">{{ $t->title }}</button>
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    <div class="p-2 w-fit h-[36rem] rounded-lg bg-white inline-flex flex-col">
        <label class="text-lg text-black font-bold">標題：<span id="title" class="text-base font-normal">冒險地圖介紹</span></label>
        <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
            <ul class="flex flex-wrap -mb-px text-sm font-medium text-center" id="default-tab" data-tabs-toggle="#default-tab-content" role="tablist">
                <li class="me-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="story-tab" data-tabs-target="#story" type="button" role="tab" aria-controls="story" aria-selected="false">故事</button>
                </li>
                <li class="me-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300" id="task-tab" data-tabs-target="#task" type="button" role="tab" aria-controls="task" aria-selected="false">任務</button>
                </li>
            </ul>
        </div>
        <div id="default-tab-content" class="w-[42rem] h-[26rem]">
            <div class="hidden p-4 rounded-lg w-full h-full overflow-y-auto" id="story" role="tabpanel" aria-labelledby="story-tab">
                {!! $adventure->worksheet->intro !!}
            </div>
            <div class="hidden p-4 rounded-lg w-full h-full overflow-y-auto" id="task" role="tabpanel" aria-labelledby="task-tab">
                {!! $adventure->worksheet->description !!}
            </div>
        </div>
        <div class="py-2 text-base leading-relaxed text-gray-500">
            <label class="text-lg text-black font-bold">獎勵：<span id="reward" class="text-base font-normal"></span></label>
        </div>
    </div>
    <div id="progress" class="w-fit h-[36rem] overflow-clip flex flex-col">
        <table class="w-full">
            <thead class="sticky top-0">
                <tr class="bg-gray-300">
                    <th scope="col" class="p-2 w-16 text-left">
                        座號
                    </th>
                    <th scope="col" class="p-2 w-32 text-left">
                        姓名
                    </th>
                    <th scope="col" class="p-2 w-[28rem] text-left">
                        進度
                    </th>
                </tr>    
            </thead>
        </table>
        <div class="flex-1 overflow-y-scroll">
            <table class="w-full">
                @foreach ($characters as $c)
                <tr class="bg-white border-b">
                    <td class="p-2 w-16">{{ $c->seat }}</td>
                    <td class="p-2 w-32">{{ $c->name }}</td>
                    <td class="p-2 w-[26rem]">
                        @php $done = $c->travel($adventure->id)->keyBy('task_id'); @endphp
                        <ol class="flex items-center w-full">
                        @foreach ($adventure->worksheet->tasks as $t)
                            @php
                                $p = $done->get($t->id);
                                $state = $p ? (($p->reviewed_at || (!$t->review && $p->completed_at)) ? 'pass' : 'wait') : 'none';
                            @endphp
                            <li id="line{{ $c->seat }}_{{ $t->id }}" data-seat="{{ $c->seat }}" data-task="{{ $t->id }}" role="line" class="flex w-full items-center @if (!$loop->last) after:content-[''] after:w-full after:h-1 after:border-4 after:inline-block @endif {{ $state == 'pass' ? 'after:border-blue-300' : 'after:border-gray-100' }}">
                                <span id="node{{ $c->seat }}_{{ $t->id }}" data-seat="{{ $c->seat }}" data-task="{{ $t->id }}" role="node" class="flex items-center justify-center w-4 h-4 rounded-full shrink-0 {{ $state == 'pass' ? 'bg-blue-300' : ($state == 'wait' ? 'bg-amber-300' : 'bg-gray-100') }}" title="{{ $t->title }}{{ $state == 'wait' ? '（待審核）' : '' }}">
                                @if ($state == 'pass')
                                    <svg class="w-3 h-3 text-blue-600" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
                                    </svg>
                                @endif
                                </span>
                            </li>
                        @endforeach
                        </ol>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
    <div id="process" class="hidden w-fit h-[36rem] overflow-clip flex-col">
        <table class="w-[40rem] table-fixed">
            <thead class="sticky top-0">
                <tr class="bg-gray-300">
                    <th scope="col" class="p-2 w-16 text-left">
                        座號
                    </th>
                    <th scope="col" class="p-2 w-32 text-left">
                        姓名
                    </th>
                    <th scope="col" class="p-2 w-32 text-left">
                        完成
                    </th>
                    <th scope="col" class="p-2 w-60 text-left">
                        評語
                    </th>
                    <th scope="col" class="p-2 w-20 text-left">
                        審核
                    </th>
                </tr>
            </thead>
        </table>
        <div class="flex-1 overflow-y-auto">
            <table class="w-[40rem] table-fixed">
                @foreach ($characters as $c)
                <tr id="char{{ $c->seat }}" class="odd:bg-white even:bg-gray-100 dark:odd:bg-gray-700 dark:even:bg-gray-600">
                    <td class="p-2 w-16">{{ $c->seat }}</td>
                    <td class="p-2 w-32">{{ $c->name }}</td>
                    <td class="p-2 w-32"><span id="done{{ $c->seat }}"></span></td>
                    <td class="p-2 w-60"><input type="text" id="comment{{ $c->seat }}" name="comment{{ $c->seat }}" value="" onchange="task_comments({{ $c->seat }})" class="w-56 border border-gray-300 focus:border-blue-700 focus:ring-1 focus:ring-blue-700 focus:outline-none active:outline-none dark:border-gray-400 dark:focus:border-blue-600 dark:focus:ring-blue-600  bg-white dark:bg-gray-700 text-black dark:text-gray-200"></td>
                    <td class="p-2 w-20 flex gap-4">
                        <label for="ok{{ $c->seat }}" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" id="ok{{ $c->seat }}" name="ok{{ $c->seat }}" value="yes" class="sr-only peer" onchange="task_review({{ $c->seat }})">
                            <div class="text-gray-300 rounded-full peer peer-checked:text-blue-600"><i class="text-2xl fa-regular fa-circle-check"></i></div>
                        </label>
                        <label for="notice{{ $c->seat }}" class="inline-flex relative items-center cursor-pointer">
                            <input type="checkbox" id="notice{{ $c->seat }}" name="notice{{ $c->seat }}" value="yes" class="sr-only peer" onchange="task_notice({{ $c->seat }})">
                            <div class="text-gray-300 rounded-full peer peer-checked:text-blue-600"><i class="text-2xl fa-solid fa-triangle-exclamation"></i></div>
                        </label>
                    </td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>
</div>
<div class="sr-only">
    <svg id="check_mark" class="w-3 h-3 text-blue-600 dark:text-blue-300" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 12">
        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5.917 5.724 10.5 15 1.5"/>
    </svg>
</div>
<script nonce="selfhost">
    var classroom = {!! $classroom->toJson(JSON_UNESCAPED_UNICODE) !!};
    var adventure = {!! $adventure->toJson(JSON_UNESCAPED_UNICODE) !!};
    var worksheet = {!! $adventure->worksheet->toJson(JSON_UNESCAPED_UNICODE) !!};
    var tid;
    var characters = new Array();
    @foreach ($characters as $c)
    characters[{{ $c->seat }}] = {!! $c->toJson(JSON_UNESCAPED_UNICODE) !!};
    @endforeach
    var tasks = new Array();
    @foreach ($adventure->worksheet->tasks as $t)
    tasks[{{ $t->id }}] = @json($t, JSON_UNESCAPED_UNICODE);
    @endforeach
    var processes = new Array();
    var initialProcesses = {};
    @foreach ($characters as $c)
    @foreach ($c->travel($adventure->id) as $proc)
    if (!initialProcesses[{{ $proc->task_id }}]) initialProcesses[{{ $proc->task_id }}] = {};
    initialProcesses[{{ $proc->task_id }}]['{{ strtolower($c->uuid) }}'] = @json($proc, JSON_UNESCAPED_UNICODE);
    @endforeach
    @endforeach
    var items = new Array();
    @foreach ($items as $t)
    items[{{ $t->id }}] = @json($t, JSON_UNESCAPED_UNICODE);
    @endforeach
    var progress_view = document.getElementById('progress');
    var process_view = document.getElementById('process');
    var check_mark = document.getElementById('check_mark');

    function task_process(tno) {
        var nodes = document.querySelectorAll('button[role="list"]');
        nodes.forEach( (node) => {
            if (node.id == 'list' + tno) {
                node.classList.remove('text-gray-500');
                node.classList.add('text-blue-500');
            } else {
                node.classList.remove('text-blue-500');
                node.classList.add('text-gray-500');
            }
        });
        if (tno == 0) {
            progress_view.classList.remove('hidden');
            progress_view.classList.add('flex');
            process_view.classList.remove('flex');
            process_view.classList.add('hidden');
            document.getElementById('title').innerHTML = '探險地圖介紹';
            document.getElementById('story').innerHTML = worksheet.intro;
            document.getElementById('task').innerHTML = worksheet.description;
            document.getElementById('reward').innerHTML = '';
            return;
        }
        progress_view.classList.remove('flex');
        progress_view.classList.add('hidden');
        process_view.classList.remove('hidden');
        process_view.classList.add('flex');
        tid = tno;
        document.getElementById('title').innerHTML = tasks[tno].title;
        document.getElementById('story').innerHTML = tasks[tno].story;
        document.getElementById('task').innerHTML = tasks[tno].task;
        var msg = '';
        if (tasks[tno].reward_xp) {
            msg += '　經驗值：' + tasks[tno].reward_xp;
        }
        if (tasks[tno].reward_gp) {
            msg += '　金幣：' + tasks[tno].reward_gp;
        }
        var myid = tasks[tno].reward_item;
        if (myid && items[myid]) {
            msg += '　道具：' + items[myid].name;
        }
        document.getElementById('reward').innerHTML = msg;
        var cachedByUuid = Object.assign({}, initialProcesses[tno] || {});
        render_task_processes(tno, cachedByUuid);
        window.axios.post('{{ route('game.get_processes') }}', {
            room_id: classroom.id,
            aid: adventure.id,
            tid: tid,
        }, {
            headers: {
                'Content-Type': 'application/json;charset=utf-8',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }).then( (response) => {
            if (!response.data || !Array.isArray(response.data.processes)) {
                console.error('get_processes invalid response:', response.data);
                return;
            }
            var mergedByUuid = Object.assign({}, initialProcesses[tno] || {});
            for (var i in response.data.processes) {
                var proc = response.data.processes[i];
                if (proc && proc.uuid) {
                    mergedByUuid[String(proc.uuid).toLowerCase()] = proc;
                }
            }
            initialProcesses[tno] = mergedByUuid;
            render_task_processes(tno, mergedByUuid);
        }).catch( (error) => {
            console.error('get_processes failed:', error.response ? error.response.data : error);
        });
    }

    function render_task_processes(tno, processesByUuid) {
        processes = [];
        for (var k in characters) {
            var charUuid = characters[k] && characters[k].uuid ? String(characters[k].uuid).toLowerCase() : '';
            var p = charUuid ? processesByUuid[charUuid] : undefined;
            if (p) {
                processes[k] = p;
            }
            var row = document.getElementById('char' + k);
            if (!row) continue;
            if (worksheet.next_task == tno || p) {
                row.classList.remove('hidden');
            } else {
                row.classList.add('hidden');
            }
            fill_row(k, p);
            set_node(k, tno, get_node_state(tno, p));
        }
    }

    function get_node_state(task_id, p) {
        if (!p) return 'none';
        if (p.reviewed_at != null) return 'pass';
        if (tasks[task_id] && !tasks[task_id].review && p.completed_at != null) return 'pass';
        return 'wait';
    }

    function fill_row(seat, p) {
        var done = document.getElementById('done' + seat);
        var comment = document.getElementById('comment' + seat);
        var ok = document.getElementById('ok' + seat);
        var notice = document.getElementById('notice' + seat);
        if (p) {
            done.innerHTML = p.completed_at ? p.completed_at : '已完成';
            comment.value = p.comments != null ? p.comments : '';
            ok.checked = (get_node_state(p.task_id, p) == 'pass');
            notice.checked = !!p.noticed;
            comment.disabled = false;
            ok.disabled = false;
            notice.disabled = false;
        } else {
            done.innerHTML = '未完成';
            comment.value = '';
            ok.checked = false;
            notice.checked = false;
            comment.disabled = true;
            ok.disabled = true;
            notice.disabled = true;
        }
    }

    function set_node(seat, task_id, state) {
        var line = document.getElementById('line' + seat + '_' + task_id);
        var node = document.getElementById('node' + seat + '_' + task_id);
        if (!line || !node) return;
        line.classList.remove('after:border-blue-300', 'after:border-gray-100');
        line.classList.add(state == 'pass' ? 'after:border-blue-300' : 'after:border-gray-100');
        node.classList.remove('bg-blue-300', 'bg-amber-300', 'bg-gray-100');
        node.classList.add(state == 'pass' ? 'bg-blue-300' : (state == 'wait' ? 'bg-amber-300' : 'bg-gray-100'));
        node.setAttribute('title', tasks[task_id].title + (state == 'wait' ? '（待審核）' : ''));
        node.innerHTML = '';
        if (state == 'pass') {
            var tmp = check_mark.cloneNode(true);
            tmp.removeAttribute('id');
            node.appendChild(tmp);
        }
    }

    function sync_cached_process(seat, process) {
        processes[seat] = process;
        if (process && process.task_id && process.uuid) {
            if (!initialProcesses[process.task_id]) initialProcesses[process.task_id] = {};
            initialProcesses[process.task_id][String(process.uuid).toLowerCase()] = process;
        }
    }

    function task_comments(seat) {
        if (!processes[seat]) return;
        var comments = document.getElementById('comment' + seat).value;
        window.axios.post('{{ route('game.process_comments') }}', {
            pid: processes[seat].id,
            comments: comments,
        }, {
            headers: {
                'Content-Type': 'application/json;charset=utf-8',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }).then( (response) => {
            sync_cached_process(seat, response.data.process);
        });
    }

    function task_notice(seat) {
        if (!processes[seat]) return;
        var node = document.getElementById('notice' + seat);
        var notice = node.checked ? 'yes' : 'no';
        window.axios.post('{{ route('game.process_notice') }}', {
            pid: processes[seat].id,
            notice: notice,
        }, {
            headers: {
                'Content-Type': 'application/json;charset=utf-8',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }).then( (response) => {
            sync_cached_process(seat, response.data.process);
        }).catch( () => {
            node.checked = !node.checked;
        });
    }

    function task_review(seat) {
        if (!processes[seat]) return;
        var node = document.getElementById('ok' + seat);
        var pass = node.checked ? 'yes' : 'no';
        window.axios.post('{{ route('game.process_pass') }}', {
            pid: processes[seat].id,
            pass: pass,
        }, {
            headers: {
                'Content-Type': 'application/json;charset=utf-8',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        }).then( (response) => {
            var process = response.data.process;
            sync_cached_process(seat, process);
            fill_row(seat, process);
            set_node(seat, process.task_id, get_node_state(process.task_id, process));
        }).catch( () => {
            node.checked = !node.checked;
        });
    }
</script>
@endsection
