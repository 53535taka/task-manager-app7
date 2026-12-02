<?php

namespace Tests\Feature;

use Tests\TestCase;

class UnauthenticatedRedirectTest extends TestCase
{
    /** @test */
    public function 未認証ユーザーはタスク一覧にアクセスするとログイン画面にリダイレクトされる(): void
    {
        $response = $this->get(route('tasks.index'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function 未認証ユーザーはタスク作成画面にアクセスするとログイン画面にリダイレクトされる(): void
    {
        $response = $this->get(route('tasks.create'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function 未認証ユーザーはカテゴリー一覧にアクセスするとログイン画面にリダイレクトされる(): void
    {
        $response = $this->get(route('categories.index'));

        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function 未認証ユーザーはカテゴリー作成画面にアクセスするとログイン画面にリダイレクトされる(): void
    {
        $response = $this->get(route('categories.create'));

        $response->assertRedirect(route('login'));
    }
}