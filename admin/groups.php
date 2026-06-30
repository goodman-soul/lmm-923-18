<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// 检查登录状态
requireLogin();

$db = getDB();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>分组管理 - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../static/css/admin.css">
</head>
<body>
    <!-- 移动端菜单按钮 -->
    <button class="mobile-menu-btn" id="mobileMenuBtn">☰</button>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="admin-container">
        <!-- 左侧导航 -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h1><?php echo SITE_NAME; ?></h1>
                <p>管理后台</p>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php" class="nav-item">
                    <span class="nav-icon">📊</span>
                    <span class="nav-text">仪表盘</span>
                </a>
                <a href="sites.php" class="nav-item">
                    <span class="nav-icon">🔗</span>
                    <span class="nav-text">网址管理</span>
                </a>
                <a href="groups.php" class="nav-item active">
                    <span class="nav-icon">📁</span>
                    <span class="nav-text">分组管理</span>
                </a>
                <a href="settings.php" class="nav-item">
                    <span class="nav-icon">⚙️</span>
                    <span class="nav-text">修改密码</span>
                </a>
                <a href="../" class="nav-item">
                    <span class="nav-icon">🏠</span>
                    <span class="nav-text">返回首页</span>
                </a>
                <a href="logout.php" class="nav-item">
                    <span class="nav-icon">🚪</span>
                    <span class="nav-text">退出登录</span>
                </a>
            </nav>
        </aside>

        <!-- 主内容区 -->
        <main class="main-content">
            <div class="content-header">
                <h2>分组管理</h2>
                <button class="btn btn-primary" onclick="showAddGroupModal()">+ 添加分组</button>
            </div>

            <div class="content-body">                <!-- 提示信息 -->
                <div class="tip-text" style="padding: 8px 0; color: var(--text-secondary); font-size: 0.85rem;">
                    💡 提示：拖动 ☰ 图标可调整分组顺序
                </div>
                <!-- 批量操作栏 -->
                <div class="batch-actions" id="batchActions">
                    <input type="checkbox" id="selectAll" class="batch-checkbox">
                    <label for="selectAll">全选</label>
                    <button class="btn btn-secondary" onclick="batchDelete()">批量删除</button>
                    <span id="selectedCount">0</span> 个项目已选择
                </div>

                <!-- 分组列表 -->
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="col-checkbox"><input type="checkbox" id="selectAllHeader" class="batch-checkbox"></th>
                                <th class="col-drag">拖拽</th>
                                <th class="hide-mobile">ID</th>
                                <th class="col-title">名称</th>
                                <th>网址数</th>
                                <th class="hide-mobile">排序</th>
                                <th class="hide-mobile">创建时间</th>
                                <th class="col-action">操作</th>
                            </tr>
                        </thead>
                        <tbody id="groupsTable">
                            <!-- 动态加载 -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- 添加/编辑分组模态框 -->
    <div id="groupModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">添加分组</h3>
                <button class="btn-close" onclick="closeGroupModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="groupForm">
                    <input type="hidden" id="groupId" name="id">
                    
                    <div class="form-group">
                        <label for="groupName">分组名称 *</label>
                        <input type="text" id="groupName" name="name" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="groupSort">排序</label>
                        <input type="number" id="groupSort" name="sort_order" class="form-input" value="0">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeGroupModal()">取消</button>
                        <button type="submit" class="btn btn-primary">保存</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="../static/js/admin.js?v=2"></script>
    <script>
        // 移动端菜单切换
        const menuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (menuBtn) {
            menuBtn.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
                menuBtn.classList.toggle('active');
            });

            overlay.addEventListener('click', function() {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                menuBtn.classList.remove('active');
            });
        }

        // 全局变量
        let selectedGroups = new Set();
        let draggedElement = null;

        // 初始化分组管理页面
        document.addEventListener('DOMContentLoaded', function() {
            loadGroups();

            // 表单提交
            document.getElementById('groupForm').addEventListener('submit', handleGroupSubmit);
        });

        // 加载分组列表
        function loadGroups() {
            fetch('api/groups.php')
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        renderGroups(data.data);
                    }
                });
        }

        // 渲染分组列表
        function renderGroups(groups) {
            const tbody = document.getElementById('groupsTable');
            if (groups.length === 0) {
                tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;">暂无数据</td></tr>';
                return;
            }

            tbody.innerHTML = groups.map(group => `
                <tr class="draggable-row" draggable="true" data-id="${group.id}" data-sort="${group.sort_order}">
                    <td class="col-checkbox"><input type="checkbox" class="batch-checkbox group-checkbox" value="${group.id}" onchange="updateSelection()"></td>
                    <td class="col-drag"><span class="drag-handle">☰</span></td>
                    <td class="hide-mobile">${group.id}</td>
                    <td class="col-title">${escapeHtml(group.name)}</td>
                    <td>${group.site_count || 0}</td>
                    <td class="hide-mobile">${group.sort_order}</td>
                    <td class="hide-mobile">${new Date(group.created_at).toLocaleString('zh-CN')}</td>
                    <td class="col-action">
                        <button class="btn-action btn-edit" onclick="editGroup(${group.id})">编辑</button>
                        <button class="btn-action btn-delete" onclick="deleteGroup(${group.id})">删除</button>
                    </td>
                </tr>
            `).join('');

            // 初始化拖拽功能
            initDragAndDrop();
        }

        // 显示添加模态框
        function showAddGroupModal() {
            document.getElementById('modalTitle').textContent = '添加分组';
            document.getElementById('groupForm').reset();
            document.getElementById('groupId').value = '';
            document.getElementById('groupModal').classList.add('show');
        }

        // 编辑分组
        function editGroup(id) {
            fetch('api/groups.php?id=' + id)
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        const group = data.data;
                        document.getElementById('modalTitle').textContent = '编辑分组';
                        document.getElementById('groupId').value = group.id;
                        document.getElementById('groupName').value = group.name;
                        document.getElementById('groupSort').value = group.sort_order;
                        document.getElementById('groupModal').classList.add('show');
                    }
                });
        }

        // 删除分组
        function deleteGroup(id) {
            showConfirm('确定要删除这个分组吗？分组下的网址也会被删除！', () => {
                fetch('api/groups.php?id=' + id, {
                    method: 'DELETE'
                })
                .then(res => res.json())
                .then(data => {
                    showMessage(data.message, data.success ? 'success' : 'error');
                    if (data.success) {
                        loadGroups();
                    }
                });
            });
        }

        // 处理表单提交
        function handleGroupSubmit(e) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            const method = data.id ? 'PUT' : 'POST';

            fetch('api/groups.php', {
                method: method,
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(data => {
                showMessage(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    closeGroupModal();
                    loadGroups();
                }
            });
        }

        // 关闭模态框
        function closeGroupModal() {
            document.getElementById('groupModal').classList.remove('show');
        }

        // 初始化拖拽功能
        function initDragAndDrop() {
            const rows = document.querySelectorAll('.draggable-row');
            
            rows.forEach(row => {
                // 桌面端拖拽事件
                row.addEventListener('dragstart', handleDragStart);
                row.addEventListener('dragover', handleDragOver);
                row.addEventListener('drop', handleDrop);
                row.addEventListener('dragend', handleDragEnd);

                // 移动端触摸事件
                const handle = row.querySelector('.drag-handle');
                if (handle) {
                    let touchStartY = 0;
                    let touchStartRow = null;

                    handle.addEventListener('touchstart', function(e) {
                        touchStartY = e.touches[0].clientY;
                        touchStartRow = row;
                        row.classList.add('dragging');
                        e.preventDefault();
                    }, { passive: false });

                    handle.addEventListener('touchmove', function(e) {
                        if (!touchStartRow) return;
                        
                        const touchY = e.touches[0].clientY;
                        const afterElement = getDragAfterElement(document.querySelector('tbody'), touchY);
                        
                        if (afterElement == null) {
                            document.querySelector('tbody').appendChild(touchStartRow);
                        } else {
                            document.querySelector('tbody').insertBefore(touchStartRow, afterElement);
                        }
                        
                        e.preventDefault();
                    }, { passive: false });

                    handle.addEventListener('touchend', function(e) {
                        if (touchStartRow) {
                            touchStartRow.classList.remove('dragging');
                            updateGroupOrder();
                            touchStartRow = null;
                        }
                        e.preventDefault();
                    }, { passive: false });
                }
            });
        }

        // 获取拖拽后应该插入的位置
        function getDragAfterElement(container, y) {
            const draggableElements = [...container.querySelectorAll('.draggable-row:not(.dragging)')];
            
            return draggableElements.reduce((closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;
                
                if (offset < 0 && offset > closest.offset) {
                    return { offset: offset, element: child };
                } else {
                    return closest;
                }
            }, { offset: Number.NEGATIVE_INFINITY }).element;
        }

        function handleDragStart(e) {
            draggedElement = this;
            this.classList.add('dragging');
            e.dataTransfer.effectAllowed = 'move';
        }

        function handleDragOver(e) {
            if (e.preventDefault) {
                e.preventDefault();
            }
            e.dataTransfer.dropEffect = 'move';
            return false;
        }

        function handleDrop(e) {
            if (e.stopPropagation) {
                e.stopPropagation();
            }

            if (draggedElement !== this) {
                const allRows = Array.from(document.querySelectorAll('.draggable-row'));
                const draggedIndex = allRows.indexOf(draggedElement);
                const targetIndex = allRows.indexOf(this);

                if (draggedIndex < targetIndex) {
                    this.parentNode.insertBefore(draggedElement, this.nextSibling);
                } else {
                    this.parentNode.insertBefore(draggedElement, this);
                }

                // 更新排序
                updateGroupOrder();
            }
            return false;
        }

        function handleDragEnd(e) {
            this.classList.remove('dragging');
        }

        // 更新分组排序
        function updateGroupOrder() {
            const rows = document.querySelectorAll('.draggable-row');
            const updates = [];

            rows.forEach((row, index) => {
                const id = row.getAttribute('data-id');
                updates.push({
                    id: id,
                    sort_order: index + 1
                });
            });

            // 批量更新排序
            fetch('api/groups.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    action: 'batch_update_order',
                    updates: updates
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showMessage('排序更新成功', 'success');
                    loadGroups();
                }
            });
        }

        // 更新选择状态
        function updateSelection() {
            const checkboxes = document.querySelectorAll('.group-checkbox:checked');
            selectedGroups.clear();
            checkboxes.forEach(cb => selectedGroups.add(cb.value));

            document.getElementById('selectedCount').textContent = selectedGroups.size;
            document.getElementById('batchActions').classList.toggle('show', selectedGroups.size > 0);
        }

        // 全选/反选
        document.getElementById('selectAll')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.group-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateSelection();
        });

        document.getElementById('selectAllHeader')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.group-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateSelection();
        });

        // 批量删除
        function batchDelete() {
            if (selectedGroups.size === 0) {
                showMessage('请选择要删除的分组', 'error');
                return;
            }

            showConfirm(`确定要删除选中的 ${selectedGroups.size} 个分组吗？`, () => {
                const deletePromises = Array.from(selectedGroups).map(id => 
                    fetch(`api/groups.php?id=${id}`, { method: 'DELETE' })
                        .then(res => res.json())
                );

                Promise.all(deletePromises).then(results => {
                    const successCount = results.filter(r => r.success).length;
                    showMessage(`成功删除 ${successCount} 个分组`, 'success');
                    selectedGroups.clear();
                    loadGroups();
                });
            });
        }
    </script>
</body>
</html>
