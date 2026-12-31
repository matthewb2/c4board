<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
// app/Config/Routes.php
// app.baseURL이 http://localhost:8080/c4bbs/ 이므로 라우트는 /c4bbs/ 하위 경로 기준(상대 경로)으로 정의합니다.

// 목록 보기: localhost:8080/c4bbs/list
$routes->get('/', 'Board::index');
$routes->get('list', 'Board::index');

// 상세 보기: localhost:8080/c4bbs/view/(:num)
// (:num)은 게시글의 ID 값을 의미합니다.
$routes->get('view', 'Board::view');
$routes->get('view/(:num)', 'Board::view/$1');

// 글쓰기 및 기타 기능
$routes->get('create', 'Board::create');
$routes->post('store', 'Board::store');

$routes->get('edit/(:num)', 'Board::edit/$1');
$routes->post('update/(:num)', 'Board::update/$1');

$routes->get('delete/(:num)', 'Board::delete/$1');
$routes->post('vote/(:num)', 'Board::vote/$1');

// 인증 관련 라우트
$routes->get('signup', 'Auth::signup');
$routes->post('register', 'Auth::register');
$routes->get('login', 'Auth::login'); // 다음 단계를 위해 미리 정의

$routes->post('loginProcess', 'Auth::loginProcess');
$routes->get('logout', 'Auth::logout');
$routes->get('profile', 'Auth::profile');
$routes->get('profile/edit', 'Auth::profileEdit');
$routes->post('profile/update', 'Auth::profileUpdate');

// 관리자 페이지 라우트
$routes->get('admin/layout', 'Admin::layout');
$routes->post('admin/layout/update', 'Admin::layoutUpdate');
$routes->post('admin/layout/reset', 'Admin::layoutReset');
$routes->get('admin/posts', 'Admin::posts');
$routes->get('admin/users', 'Admin::users');

$routes->get('admin/boardCreate', 'Admin::boardCreate');
$routes->post('admin/boardStore', 'Admin::boardStore');

$routes->get('admin/boardPosts/(:num)', 'Admin::boardPosts/$1');

$routes->get('admin/boardEdit/(:num)', 'Admin::boardEdit/$1');
$routes->post('admin/boardUpdate/(:num)', 'Admin::boardUpdate/$1');
$routes->get('admin/boardDelete/(:num)', 'Admin::boardDelete/$1');
$routes->post('admin/ipBanStore', 'Admin::ipBanStore');
$routes->post('admin/ipBanDelete/(:num)', 'Admin::ipBanDelete/$1');

$routes->get('admin/userEdit/(:num)', 'Admin::userEdit/$1');
$routes->post('admin/userUpdate/(:num)', 'Admin::userUpdate/$1');
// 접속 주소: localhost:8080/c4bbs/install
$routes->get('install', 'Install::index');

// 접속 주소: localhost:8080/c4bbs/setup (install/setup이 아님!)
$routes->post('setup', 'Install::setup');
