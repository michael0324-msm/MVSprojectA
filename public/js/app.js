$(document).ready(function () {
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            'X-Requested-With': 'XMLHttpRequest'
        }
    });

    autoRefreshAccountsTable();

    $('#editAccountBtn').click(function (e) {
        e.preventDefault();

        const accountId = $('#accountId').val();

        if (!accountId) {
            showMessage('#message', 'Account ID not found.', 'danger');
            return;
        }

        $.ajax({
            url: '/accounts/' + accountId,
            type: 'PUT',
            data: {
                username: $('#username').val(),
                email: $('#email').val(),
                role: $('#role').val(),
                is_active: $('#is_active').val(),
                password: $('#password').val(),
                password_confirmation: $('#password_confirmation').val(),
                fname: $('#fname').val(),
                mname: $('#mname').val(),
                lname: $('#lname').val(),
                degree_id: $('#degree_id').val(),
                contactno: $('#contactno').val()
            },
            success: function (response) {
                showMessage('#message', response.message || 'Account updated successfully.', 'success');
            },
            error: function (xhr) {
                handleAjaxError(xhr, '#message');
            }
        });
    });

    $('#saveBtn').click(function (e) {
        e.preventDefault();

        const formData = new FormData();
        formData.append('fname', $('#fname').val());
        formData.append('mname', $('#mname').val());
        formData.append('lname', $('#lname').val());
        formData.append('degree_id', $('#degree_id').val());
        formData.append('email', $('#email').val());
        formData.append('contactno', $('#contactno').val());
        formData.append('username', $('#username').val());
        formData.append('password', $('#password').val());
        formData.append('password_confirmation', $('#password').val());

        const photo = $('#photo')[0]?.files[0];
        if (photo) {
            formData.append('photo', photo);
        }

        $.ajax({
            url: '/student',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                showMessage('#message', response.message || 'Student saved successfully.', 'success');
                redirectAfterDelay(response.redirect);
            },
            error: function (xhr) {
                handleAjaxError(xhr, '#message');
            }
        });
    });

    $('#updateStudentBtn').click(function (e) {
        e.preventDefault();

        const studentId = $('#studentId').val();

        $.ajax({
            url: '/student/' + studentId,
            type: 'POST',
            data: {
                _method: 'PUT',
                fname: $('#fname').val(),
                mname: $('#mname').val(),
                lname: $('#lname').val(),
                degree_id: $('#degree_id').val(),
                email: $('#email').val(),
                contactno: $('#contactno').val()
            },
            success: function (response) {
                showMessage('#message', response.message || 'Student updated successfully.', 'success');
                redirectAfterDelay(response.redirect);
            },
            error: function (xhr) {
                handleAjaxError(xhr, '#message');
            }
        });
    });

    $('#saveTeacherBtn').click(function (e) {
        e.preventDefault();

        $.ajax({
            url: '/teacher',
            type: 'POST',
            data: {
                fname: $('#fname').val(),
                mname: $('#mname').val(),
                lname: $('#lname').val(),
                contactno: $('#contactno').val(),
                username: $('#username').val(),
                email: $('#email').val(),
                password: $('#password').val(),
                password_confirmation: $('#password_confirmation').val()
            },
            success: function (response) {
                showMessage('#message', response.message || 'Teacher saved successfully.', 'success');
                redirectAfterDelay(response.redirect);
            },
            error: function (xhr) {
                handleAjaxError(xhr, '#message');
            }
        });
    });

    $('#updateTeacherBtn').click(function (e) {
        e.preventDefault();

        const teacherId = $('#teacherId').val();

        $.ajax({
            url: '/teacher/' + teacherId,
            type: 'POST',
            data: {
                _method: 'PUT',
                fname: $('#fname').val(),
                mname: $('#mname').val(),
                lname: $('#lname').val(),
                contactno: $('#contactno').val(),
                username: $('#username').val(),
                email: $('#email').val()
            },
            success: function (response) {
                showMessage('#message', response.message || 'Teacher updated successfully.', 'success');
                redirectAfterDelay(response.redirect);
            },
            error: function (xhr) {
                handleAjaxError(xhr, '#message');
            }
        });
    });

    $('#saveDegreeBtn').click(function (e) {
        e.preventDefault();

        $.ajax({
            url: '/degree',
            type: 'POST',
            data: {
                degree_title: $('#degree_title').val()
            },
            success: function (response) {
                showMessage('#message', response.message || 'Degree saved successfully.', 'success');
                redirectAfterDelay(response.redirect);
            },
            error: function (xhr) {
                handleAjaxError(xhr, '#message');
            }
        });
    });

    $('#updateDegreeBtn').click(function (e) {
        e.preventDefault();

        const degreeId = $('#degreeId').val();

        $.ajax({
            url: '/degree/' + degreeId,
            type: 'POST',
            data: {
                _method: 'PUT',
                degree_title: $('#degree_title').val()
            },
            success: function (response) {
                showMessage('#message', response.message || 'Degree updated successfully.', 'success');
                redirectAfterDelay(response.redirect);
            },
            error: function (xhr) {
                handleAjaxError(xhr, '#message');
            }
        });
    });

    $(document).on('click', '.view-student-btn', function (e) {
        e.preventDefault();
        viewStudent($(this).data('id'));
    });
});

function showMessage(target, message, type) {
    $(target).html('<div class="alert alert-' + type + '">' + message + '</div>');
}

function handleAjaxError(xhr, target) {
    if (xhr.status === 422 && xhr.responseJSON?.errors) {
        const errors = Object.values(xhr.responseJSON.errors).flat().join('<br>');
        showMessage(target, errors, 'danger');
        return;
    }

    showMessage(target, xhr.responseJSON?.message || 'Something went wrong.', 'danger');
}

function redirectAfterDelay(url) {
    if (!url) {
        return;
    }

    setTimeout(function () {
        window.location.href = url;
    }, 800);
}

function viewStudent(id) {
    $('#studentDetailsCard').hide();

    $.ajax({
        url: '/student/' + id,
        type: 'GET',
        success: function (response) {
            $('#studentDetailsTitle').text(response.title || 'Student Details');
            $('#studentDetails').html(response.html);
            $('#studentDetailsCard').show();
        },
        error: function (xhr) {
            handleAjaxError(xhr, '#message');
        }
    });
}

function deleteAccount(id) {
    $.ajax({
        url: '/accounts/' + id,
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            showMessage('#message', response.message || 'Account deleted successfully.', 'success');
        },
        error: function (xhr) {
            handleAjaxError(xhr, '#message');
        }
    });
}

function deleteStudent(id) {
    $.ajax({
        url: '/student/' + id,
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            showMessage('#message', response.message || 'Student deleted successfully.', 'success');
            setTimeout(function () {
                window.location.reload();
            }, 500);
        },
        error: function (xhr) {
            handleAjaxError(xhr, '#message');
        }
    });
}

function deleteTeacher(id) {
    $.ajax({
        url: '/teacher/' + id,
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            showMessage('#message', response.message || 'Teacher deleted successfully.', 'success');
            setTimeout(function () {
                window.location.reload();
            }, 500);
        },
        error: function (xhr) {
            handleAjaxError(xhr, '#message');
        }
    });
}

function deleteDegree(id) {
    $.ajax({
        url: '/degree/' + id,
        type: 'DELETE',
        data: {
            _token: $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            showMessage('#message', response.message || 'Degree deleted successfully.', 'success');
            setTimeout(function () {
                window.location.reload();
            }, 500);
        },
        error: function (xhr) {
            handleAjaxError(xhr, '#message');
        }
    });
}

function autoRefreshAccountsTable() {
    if (!$('#accountsTableRegion').length) {
        return;
    }

    setInterval(function () {
        $.ajax({
            url: '/admin/dashboard/accounts-table',
            type: 'GET',
            success: function (response) {
                if (response.html) {
                    $('#accountsTableRegion').html(response.html);
                }
            }
        });
    }, 3000);
}
