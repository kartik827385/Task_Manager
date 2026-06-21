    </div> <!-- end container -->
</main>

<?php if(isset($_SESSION['user_id'])): ?>
<!-- Global Floating Chatbot Assistant Icon -->
<a href="assistant.php" class="floating-chatbot-btn" title="Open AI Assistant">
    <i class="fa-solid fa-robot"></i>
</a>
<style>
    .floating-chatbot-btn {
        position: fixed;
        bottom: 30px;
        right: 30px; /* Default placement. Will be adjusted on dashboard if bell exists */
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #e09f3e 0%, #996e4f 100%);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 8px 25px rgba(228, 181, 105, 0.4);
        border: 2px solid rgba(81, 76, 76, 0.2);
        z-index: 1050;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .floating-chatbot-btn:hover {
        transform: scale(1.1) translateY(-5px);
        box-shadow: 0 12px 30px rgba(224, 107, 12, 0.6);
        color: white;
    }

    /* Small breathing animation to make it noticeable */
    @keyframes botBreathe {
        0% { transform: translateY(0); }
        50% { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(118, 75, 162, 0.6); }
        100% { transform: translateY(0); }
    }
    
    .floating-chatbot-btn {
        animation: botBreathe 4s ease-in-out infinite;
    }
    
    .floating-chatbot-btn:hover {
        animation: none; /* Stop breathing when hovered */
    }
</style>
<?php endif; ?>

<footer style="margin-top: auto; padding: 20px 0; background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(15px); -webkit-backdrop-filter: blur(15px); border-top: 1px solid rgba(255, 255, 255, 0.2); text-align: center; color: white;">
    <div class="container">
        <p style="margin: 0; font-size: 14px; opacity: 0.6;">
            
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
