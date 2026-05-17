@push('styles')
    @vite('resources/css/client-message.css')
@endpush

<div class="client-message">

    {{-- Left panel: conversation list --}}
    <div class="search-message-container">
        <div class="search-section">
            <input type="search" placeholder="Search conversations..." name="search">
        </div>

        <div class="people-section">
            <p class="group-head">Conversations</p>

            @forelse($conversations ?? [] as $person)
                <a href="{{ route('client.messages', ['user' => $person->id]) }}"
                   style="text-decoration:none;color:inherit;">
                    <div class="message-data {{ isset($activeUser) && $activeUser?->id === $person->id ? 'active-convo' : '' }}">
                        <img src="{{ asset('images/profile.png') }}" alt="">
                        <div class="message-text">
                            <p>{{ $person->name }}</p>
                            <p style="opacity:0.5;font-size:12px;">
                                {{ Str::limit($person->last_message?->body ?? 'No messages', 30) }}
                            </p>
                        </div>
                        <p class="message-time">
                            {{ $person->last_message?->created_at?->format('g:ia') ?? '' }}
                        </p>
                    </div>
                </a>
                <div class="message-line"></div>
            @empty
                <div style="padding:16px;color:#afafaf;font-size:13px;text-align:center;">
                    No conversations yet.<br>
                    <a href="{{ route('client.services') }}" style="font-size:12px;">Browse workers to start a chat.</a>
                </div>
            @endforelse
        </div>
    </div>

    {{-- Right panel: chat window --}}
    <div class="chat-box">
        @if(isset($activeUser) && $activeUser)
            <div class="head-section">
                <div class="chat-head">
                    <div class="sub">
                        <img src="{{ asset('images/profile.png') }}" alt="">
                        <div class="chat-info">
                            <span>{{ $activeUser->name }}</span>
                            <span class="sub-info">{{ ucfirst($activeUser->role) }}</span>
                        </div>
                    </div>
                </div>
                <div class="chat-line"></div>
            </div>

            <div class="messagesss">
                @forelse($activeMessages ?? [] as $msg)
                    @if($msg->sender_id === auth()->id())
                        <div class="send-message">
                            <span class="my-message">{{ $msg->body }}</span>
                            <img src="{{ asset('images/profile.png') }}" alt="">
                        </div>
                    @else
                        <div class="read-message">
                            <img src="{{ asset('images/profile.png') }}" alt="">
                            <span class="other-message">{{ $msg->body }}</span>
                        </div>
                    @endif
                @empty
                    <div style="text-align:center;padding:24px;color:#aaa;font-size:13px;">
                        Say hello to {{ $activeUser->name }}!
                    </div>
                @endforelse
            </div>

            <div class="enter-message">
                <form method="POST" action="{{ route('client.messages.send') }}">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $activeUser->id }}">
                    <input type="text" name="body" placeholder="Type a message..." required>
                    <button type="submit" class="btn">Send</button>
                </form>
            </div>
        @else
            <div style="display:flex;align-items:center;justify-content:center;height:100%;color:#aaa;font-size:14px;">
                Select a conversation to start messaging.
            </div>
        @endif
    </div>

</div>
