package ec.etudejaponaise.models;

import javax.persistence.Entity;
import javax.persistence.GeneratedValue;

import org.springframework.data.annotation.Id;

import lombok.AllArgsConstructor;
import lombok.Data;
import lombok.NoArgsConstructor;

@Data
@NoArgsConstructor
@AllArgsConstructor
@Entity
public class Publication {

	@Id @GeneratedValue private Long id;
	private String author;
	private String title;
	private String publisher;
	private String year; 
	private String isbn;
	private String summary;
	private String picture;
	private String pictureName;
}
