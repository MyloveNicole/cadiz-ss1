// RotatingRecycleBackground.java
import javax.swing.*;
import java.awt.*;
import java.awt.event.*;
import java.awt.image.*;
import javax.imageio.ImageIO;
import java.io.File;

public class RotatingRecycleBackground extends JPanel implements ActionListener {
    private BufferedImage recycleImage;
    private double angle = 0;
    private Timer timer;

    public RotatingRecycleBackground() {
        try {
            recycleImage = ImageIO.read(new File("recycle.png")); // Use your image path
        } catch (Exception e) {
            JOptionPane.showMessageDialog(this, "Image not found!");
            System.exit(1);
        }
        timer = new Timer(20, this); // 50 FPS
        timer.start();
    }

    @Override
    protected void paintComponent(Graphics g) {
        super.paintComponent(g);
        if (recycleImage != null) {
            Graphics2D g2d = (Graphics2D) g.create();
            int x = getWidth() / 2;
            int y = getHeight() / 2;
            int imgW = recycleImage.getWidth();
            int imgH = recycleImage.getHeight();
            g2d.translate(x, y);
            g2d.rotate(angle);
            g2d.drawImage(recycleImage, -imgW / 2, -imgH / 2, null);
            g2d.dispose();
        }
    }

    @Override
    public void actionPerformed(ActionEvent e) {
        angle += 0.02; // Rotate by small increments
        repaint();
    }

    public static void main(String[] args) {
        JFrame frame = new JFrame("Rotating Recycle Logo Background");
        frame.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        frame.setSize(600, 600);
        frame.setContentPane(new RotatingRecycleBackground());
        frame.setVisible(true);
    }
}