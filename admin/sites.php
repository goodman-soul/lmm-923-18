<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';

// 检查登录状态
requireLogin();

$db = getDB();

// 获取所有分组
$groupsStmt = $db->query("SELECT * FROM groups ORDER BY sort_order");
$groups = $groupsStmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>网址管理 - <?php echo SITE_NAME; ?></title>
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
                <a href="sites.php" class="nav-item active">
                    <span class="nav-icon">🔗</span>
                    <span class="nav-text">网址管理</span>
                </a>
                <a href="groups.php" class="nav-item">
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
                <h2>网址管理</h2>
                <button class="btn btn-primary" onclick="showAddModal()">+ 添加网址</button>
            </div>

            <div class="content-body">
                <!-- 筛选和搜索 -->
                <div class="filter-bar">
                    <select id="filterGroup" class="form-select">
                        <option value="">全部分组</option>
                        <?php foreach ($groups as $group): ?>
                            <option value="<?php echo $group['id']; ?>"><?php echo htmlspecialchars($group['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" id="searchSite" class="form-input" placeholder="搜索网址标题...">
                </div>

                <!-- 提示信息 -->
                <div class="tip-text" style="padding: 8px 0; color: var(--text-secondary); font-size: 0.85rem;">
                    💡 提示：拖动 ☰ 图标可调整同一分组内的网址顺序
                </div>

                <!-- 批量操作栏 -->
                <div class="batch-actions" id="batchActions">
                    <input type="checkbox" id="selectAll" class="batch-checkbox">
                    <label for="selectAll">全选</label>
                    <button class="btn btn-secondary" onclick="batchDelete()">批量删除</button>
                    <span id="selectedCount">0</span> 个项目已选择
                </div>

                <!-- 网址列表 -->
                <div class="table-container">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="col-checkbox"><input type="checkbox" id="selectAllHeader" class="batch-checkbox"></th>
                                <th class="col-drag">拖拽</th>
                                <th class="hide-mobile">ID</th>
                                <th class="col-title">标题</th>
                                <th class="hide-mobile">网址</th>
                                <th class="col-group hide-mobile-full">分组</th>
                                <th class="hide-mobile">描述</th>
                                <th class="hide-mobile">推荐</th>
                                <th class="hide-mobile">排序</th>
                                <th class="col-action">操作</th>
                            </tr>
                        </thead>
                        <tbody id="sitesTable">
                            <!-- 动态加载 -->
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- 添加/编辑网址模态框 -->
    <div id="siteModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">添加网址</h3>
                <button class="btn-close" onclick="closeModal()">&times;</button>
            </div>
            <div class="modal-body">
                <form id="siteForm">
                    <input type="hidden" id="siteId" name="id">
                    
                    <div class="form-group">
                        <label for="siteTitle">标题 *</label>
                        <input type="text" id="siteTitle" name="title" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="siteUrl">网址 *</label>
                        <input type="url" id="siteUrl" name="url" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label for="siteGroup">分组 *</label>
                        <select id="siteGroup" name="group_id" class="form-select" required>
                            <?php foreach ($groups as $group): ?>
                                <option value="<?php echo $group['id']; ?>"><?php echo htmlspecialchars($group['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="siteDescription">描述</label>
                        <textarea id="siteDescription" name="description" class="form-textarea" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="siteIcon">图标网址</label>
                        <input type="url" id="siteIcon" name="icon" class="form-input" placeholder="https://example.com/icon.png">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="siteFeatured">
                                <input type="checkbox" id="siteFeatured" name="is_featured" value="1">
                                设为推荐
                            </label>
                        </div>

                        <div class="form-group">
                            <label for="siteSort">排序</label>
                            <input type="number" id="siteSort" name="sort_order" class="form-input" value="0">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" onclick="closeModal()">取消</button>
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
        let selectedSites = new Set();
        let draggedElement = null;

        // 初始化网址管理页面
        document.addEventListener('DOMContentLoaded', function() {
            loadSites();

            // 筛选和搜索
            document.getElementById('filterGroup').addEventListener('change', loadSites);
            document.getElementById('searchSite').addEventListener('input', debounce(loadSites, 300));

            // 表单提交
            document.getElementById('siteForm').addEventListener('submit', handleSiteSubmit);
        });

        // 加载网址列表
        function loadSites() {
            const groupId = document.getElementById('filterGroup').value;
            const search = document.getElementById('searchSite').value;
            
            const params = new URLSearchParams();
            if (groupId) params.append('group_id', groupId);
            if (search) params.append('search', search);

            fetch('api/sites.php?' + params)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        renderSites(data.data);
                    }
                });
        }

        // 渲染网址列表
        function renderSites(sites) {
            const tbody = document.getElementById('sitesTable');
            if (sites.length === 0) {
                tbody.innerHTML = '<tr><td colspan="10" style="text-align:center;">暂无数据</td></tr>';
                return;
            }

            tbody.innerHTML = sites.map(site => `
                <tr class="draggable-row" draggable="true" data-id="${site.id}" data-sort="${site.sort_order}" data-group="${site.group_id || ''}">
                    <td class="col-checkbox"><input type="checkbox" class="batch-checkbox site-checkbox" value="${site.id}" onchange="updateSelection()"></td>
                    <td class="col-drag"><span class="drag-handle">☰</span></td>
                    <td class="hide-mobile">${site.id}</td>
                    <td class="col-title">
                        <div class="title-text">${escapeHtml(site.title)}</div>
                        <div class="group-tag show-mobile"><span class="badge">${escapeHtml(site.group_name || '')}</span></div>
                    </td>
                    <td class="hide-mobile"><a href="${escapeHtml(site.url)}" target="_blank" class="url-link">${escapeHtml(site.url)}</a></td>
                    <td class="col-group hide-mobile-full"><span class="badge">${escapeHtml(site.group_name || '')}</span></td>
                    <td class="hide-mobile">${escapeHtml(site.description || '-')}</td>
                    <td class="hide-mobile">${site.is_featured == 1 ? '⭐' : '-'}</td>
                    <td class="hide-mobile">${site.sort_order}</td>
                    <td class="col-action">
                        <button class="btn-action btn-edit" onclick="editSite(${site.id})">编辑</button>
                        <button class="btn-action btn-delete" onclick="deleteSite(${site.id})">删除</button>
                    </td>
                </tr>
            `).join('');

            // 初始化拖拽功能
            initDragAndDrop();
        }

        // 显示添加模态框
        function showAddModal() {
            document.getElementById('modalTitle').textContent = '添加网址';
            document.getElementById('siteForm').reset();
            document.getElementById('siteId').value = '';
            document.getElementById('siteModal').classList.add('show');
        }

        // 编辑网址
        function editSite(id) {
            fetch('api/sites.php?id=' + id)
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data) {
                        const site = data.data;
                        document.getElementById('modalTitle').textContent = '编辑网址';
                        document.getElementById('siteId').value = site.id;
                        document.getElementById('siteTitle').value = site.title;
                        document.getElementById('siteUrl').value = site.url;
                        document.getElementById('siteGroup').value = site.group_id;
                        document.getElementById('siteDescription').value = site.description || '';
                        document.getElementById('siteIcon').value = site.icon || '';
                        document.getElementById('siteFeatured').checked = site.is_featured == 1;
                        document.getElementById('siteSort').value = site.sort_order;
                        document.getElementById('siteModal').classList.add('show');
                    }
                });
        }

        // 删除网址
        function deleteSite(id) {
            showConfirm('确定要删除这个网址吗？', () => {
                fetch('api/sites.php?id=' + id, {
                    method: 'DELETE'
                })
                .then(res => res.json())
                .then(data => {
                    showMessage(data.message, data.success ? 'success' : 'error');
                    if (data.success) {
                        loadSites();
                    }
                });
            });
        }

        // 处理表单提交
        function handleSiteSubmit(e) {
            e.preventDefault();
            
            const formData = new FormData(e.target);
            const data = Object.fromEntries(formData);
            const method = data.id ? 'PUT' : 'POST';

            fetch('api/sites.php', {
                method: method,
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(data => {
                showMessage(data.message, data.success ? 'success' : 'error');
                if (data.success) {
                    closeModal();
                    loadSites();
                }
            });
        }

        // 关闭模态框
        function closeModal() {
            document.getElementById('siteModal').classList.remove('show');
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
                        const deltaY = touchY - touchStartY;
                        
                        // 找到最近的目标行
                        const allRows = Array.from(document.querySelectorAll('.draggable-row'));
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
                            updateSiteOrder();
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
                // 只允许同分组内拖拽
                const draggedGroup = draggedElement.getAttribute('data-group');
                const targetGroup = this.getAttribute('data-group');
                
                if (draggedGroup !== targetGroup) {
                    showMessage('只能在同一分组内调整顺序', 'error');
                    return false;
                }

                const allRows = Array.from(document.querySelectorAll('.draggable-row'));
                const draggedIndex = allRows.indexOf(draggedElement);
                const targetIndex = allRows.indexOf(this);

                if (draggedIndex < targetIndex) {
                    this.parentNode.insertBefore(draggedElement, this.nextSibling);
                } else {
                    this.parentNode.insertBefore(draggedElement, this);
                }

                // 更新排序
                updateSiteOrder();
            }
            return false;
        }

        function handleDragEnd(e) {
            this.classList.remove('dragging');
        }

        // 更新网址排序
        function updateSiteOrder() {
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
            fetch('api/sites.php', {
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
                    loadSites();
                }
            });
        }

        // 更新选择状态
        function updateSelection() {
            const checkboxes = document.querySelectorAll('.site-checkbox:checked');
            selectedSites.clear();
            checkboxes.forEach(cb => selectedSites.add(cb.value));

            document.getElementById('selectedCount').textContent = selectedSites.size;
            document.getElementById('batchActions').classList.toggle('show', selectedSites.size > 0);
        }

        // 全选/反选
        document.getElementById('selectAll')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.site-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateSelection();
        });

        document.getElementById('selectAllHeader')?.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.site-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
            updateSelection();
        });

        // 批量删除
        function batchDelete() {
            if (selectedSites.size === 0) {
                showMessage('请选择要删除的网址', 'error');
                return;
            }

            showConfirm(`确定要删除选中的 ${selectedSites.size} 个网址吗？`, () => {
                const deletePromises = Array.from(selectedSites).map(id => 
                    fetch(`api/sites.php?id=${id}`, { method: 'DELETE' })
                        .then(res => res.json())
                );

                Promise.all(deletePromises).then(results => {
                    const successCount = results.filter(r => r.success).length;
                    showMessage(`成功删除 ${successCount} 个网址`, 'success');
                    selectedSites.clear();
                    loadSites();
                });
            });
        }
    </script>
</body>
</html>
