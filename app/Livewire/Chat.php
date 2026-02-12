<?php
namespace App\Livewire;
use App\Models\Message;
use App\Models\User; 
use App\Models\Chat as ChatModel;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;



Class Chat extends Component
{
    public $viewMode="chats"; //show chats or users in navbar of chatbox
    public $users, $chats, $selectedChat = null, $selectedUser=null;
   
    public function render()
    {
        return view('components.⚡chat');
    }
    // to toggle between chats and users view in menu
    public function toggleViewMode(): void
    {
        if($this->viewMode === 'chats') {
            $this->viewMode = 'users';
            $this->selectedChat = null;
            $this->selectedUser = null;
            $this->loadUsers();
        } else {
            $this->viewMode = 'chats';
            $this->loadChats();
        }
    }
    // to load the chats of the authenticated user with the related users and messages
    public function mount(): void
    {
        $this->loadChats();
    }
    // to load the chats of the authenticated user with the related users and messages
    public function loadChats()
    {
        $this->chats = Auth::user()->chats()->with(['userOne', 'userTwo', 'messages'])->get();
    }
    // to load all users except the authenticated user
    public function loadUsers()
    {
        $this->users = User::whereNot('id', Auth::id())->get();
    }
    // when the user clicks on a user in the users list, it will create or get the chat between the authenticated user and the selected user, then it will switch to the chats view and reload the chats to show the selected chat
    public function selectUser($userId) : void
    {
        $user = User::find($userId);
        if(!$user) return;
        //here to get the selectes user so we can display his name and avatar in the chat header
        $this->selectedUser = $user;
        $chat = ChatModel::getOrCreateChatBetweenUsers(Auth::id(), $userId);
        $this->selectedChat = $chat;
        $this->toggleViewMode();
    }
    // when the user clicks on a chat in the chats list, it will set the selected chat to the clicked chat, then it will show the messages of the selected chat
    public function selectChat($chatId) : void
    { 
        $chat = ChatModel::find($chatId);
        if(!$chat || !$chat->isChatContainsUser(auth()->id()))return;
        // to display user name and avatar in the chat header
        $this->selectedUser = $chat->getOtherUser();
        $this->selectedChat = $chat;
        //we have this event in public/chat.js file to active/scroll to the bottom of the chat area when a chat is selected
        $this->dispatch('chatSelected');
    }
} 
    
?>